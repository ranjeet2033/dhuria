<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class RazorpayIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function createTestProduct(int $qty = 10): Product
    {
        $category = Category::create([
            'name' => 'Ayurvedic Care',
            'slug' => 'ayurvedic-care',
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Liver Detox Capsule',
            'slug' => 'liver-detox-capsule',
            'price' => 2499.00,
            'quantity' => $qty,
            'is_active' => true,
        ]);
    }

    public function test_checkout_with_razorpay_when_keys_missing_restores_cart_and_cancels_order(): void
    {
        config(['services.razorpay.key' => null, 'services.razorpay.secret' => null]);
        Cache::forget('site_settings');

        $product = $this->createTestProduct(5);

        $response = $this->withSession([
            'cart' => [
                $product->id => [
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 2,
                    'image' => 'images/card_liver_detox_hd.jpg',
                    'slug' => $product->slug,
                ],
            ],
        ])->post('/checkout', [
            'shipping_name' => 'Rahul Sharma',
            'shipping_email' => 'rahul@example.com',
            'shipping_phone' => '9876543210',
            'delivery_type' => 'online_delivery',
            'shipping_address' => '123 MG Road',
            'shipping_city' => 'Delhi',
            'shipping_state' => 'Delhi',
            'shipping_zip' => '110001',
            'payment_method' => 'razorpay',
        ]);

        $response->assertRedirect('/checkout');
        $response->assertSessionHas('error');

        $product->refresh();
        $this->assertEquals(5, $product->quantity);
        $this->assertDatabaseHas('orders', [
            'payment_method' => 'razorpay',
            'status' => 'cancelled',
            'payment_status' => 'failed',
        ]);
    }

    public function test_razorpay_callback_verifies_valid_signature_and_completes_order(): void
    {
        $key = 'rzp_test_key_123';
        $secret = 'rzp_test_secret_456';
        config(['services.razorpay.key' => $key, 'services.razorpay.secret' => $secret]);

        $product = $this->createTestProduct(8);

        $order = Order::create([
            'order_number' => 'ORD-TEST-001',
            'total_amount' => 2499.00,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'razorpay',
            'delivery_type' => 'online_delivery',
            'razorpay_order_id' => 'order_RzpTest001',
            'shipping_name' => 'Rahul Sharma',
            'shipping_email' => 'rahul@example.com',
            'shipping_phone' => '9876543210',
            'shipping_address' => '123 MG Road',
            'shipping_city' => 'Delhi',
            'shipping_state' => 'Delhi',
            'shipping_zip' => '110001',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => 2499.00,
            'total_price' => 2499.00,
        ]);

        $paymentId = 'pay_RzpTest001';
        $signature = hash_hmac('sha256', 'order_RzpTest001|' . $paymentId, $secret);

        $response = $this->post('/checkout/razorpay-callback', [
            'razorpay_order_id' => 'order_RzpTest001',
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);

        $response->assertRedirect(route('checkout.success', ['order_number' => 'ORD-TEST-001']));
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'completed',
            'status' => 'processing',
            'razorpay_payment_id' => $paymentId,
            'razorpay_signature' => $signature,
        ]);
    }

    public function test_razorpay_callback_rejects_invalid_signature_and_restores_stock(): void
    {
        config(['services.razorpay.key' => 'rzp_test_key_123', 'services.razorpay.secret' => 'rzp_test_secret_456']);

        $product = $this->createTestProduct(7);

        $order = Order::create([
            'order_number' => 'ORD-TEST-002',
            'total_amount' => 2499.00,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'razorpay',
            'delivery_type' => 'online_delivery',
            'razorpay_order_id' => 'order_RzpTest002',
            'shipping_name' => 'Rahul Sharma',
            'shipping_email' => 'rahul@example.com',
            'shipping_phone' => '9876543210',
            'shipping_address' => '123 MG Road',
            'shipping_city' => 'Delhi',
            'shipping_state' => 'Delhi',
            'shipping_zip' => '110001',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'unit_price' => 2499.00,
            'total_price' => 4998.00,
        ]);

        $response = $this->post('/checkout/razorpay-callback', [
            'razorpay_order_id' => 'order_RzpTest002',
            'razorpay_payment_id' => 'pay_BadSig',
            'razorpay_signature' => 'invalid_signature_value',
        ]);

        $response->assertRedirect('/checkout');
        $response->assertSessionHas('error');

        $product->refresh();
        $this->assertEquals(9, $product->quantity);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'cancelled',
            'payment_status' => 'failed',
        ]);
    }

    public function test_razorpay_webhook_reads_admin_settings_and_marks_payment_captured(): void
    {
        config([
            'services.razorpay.key' => null,
            'services.razorpay.secret' => null,
            'services.razorpay.webhook_secret' => null,
        ]);
        Cache::forget('site_settings');

        Setting::create(['key' => 'razorpay_key', 'value' => 'rzp_test_admin_key']);
        Setting::create(['key' => 'razorpay_secret', 'value' => 'rzp_test_admin_secret']);
        Setting::create(['key' => 'razorpay_webhook_secret', 'value' => 'whsec_admin_123']);

        $order = Order::create([
            'order_number' => 'ORD-TEST-003',
            'total_amount' => 2499.00,
            'status' => 'pending',
            'payment_status' => 'pending',
            'payment_method' => 'razorpay',
            'delivery_type' => 'online_delivery',
            'razorpay_order_id' => 'order_RzpWebhook003',
            'shipping_name' => 'Rahul Sharma',
            'shipping_email' => 'rahul@example.com',
            'shipping_phone' => '9876543210',
            'shipping_address' => '123 MG Road',
            'shipping_city' => 'Delhi',
            'shipping_state' => 'Delhi',
            'shipping_zip' => '110001',
        ]);

        $payload = json_encode([
            'event' => 'payment.captured',
            'payload' => [
                'payment' => [
                    'entity' => [
                        'id' => 'pay_Webhook999',
                        'order_id' => 'order_RzpWebhook003',
                    ],
                ],
            ],
        ]);
        $signature = hash_hmac('sha256', $payload, 'whsec_admin_123');

        $response = $this->call(
            'POST',
            '/webhook/razorpay',
            [],
            [],
            [],
            ['HTTP_X_RAZORPAY_SIGNATURE' => $signature, 'CONTENT_TYPE' => 'application/json'],
            $payload
        );

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'completed',
            'status' => 'processing',
            'razorpay_payment_id' => 'pay_Webhook999',
        ]);
    }
}
