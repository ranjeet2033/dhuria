<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Services\ShiprocketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ShiprocketServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_shiprocket_creates_shipment_with_mocked_api(): void
    {
        Setting::create(['key' => 'shiprocket_email', 'value' => 'seller@dhuria.in']);
        Setting::create(['key' => 'shiprocket_password', 'value' => 'secret123']);
        Setting::create(['key' => 'shiprocket_pickup_location', 'value' => 'Primary']);

        Http::fake([
            'https://apiv2.shiprocket.in/v1/external/auth/login' => Http::response([
                'token' => 'fake_jwt_token',
            ], 200),
            'https://apiv2.shiprocket.in/v1/external/orders/create/adhoc' => Http::response([
                'order_id' => 998877,
                'shipment_id' => 554433,
                'awb_code' => 'AWB123456789',
            ], 200),
        ]);

        $cat = Category::create(['name' => 'Herbs', 'slug' => 'herbs', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Liver Detox Capsule',
            'slug' => 'liver-detox-capsule',
            'sku' => 'DH-LIV-01',
            'price' => 2499,
            'quantity' => 10,
            'weight' => 0.3,
            'length' => 12,
            'width' => 8,
            'height' => 6,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-SR-001',
            'total_amount' => 2499,
            'status' => 'processing',
            'payment_status' => 'completed',
            'payment_method' => 'razorpay',
            'delivery_type' => 'online_delivery',
            'shipping_name' => 'Rahul Sharma',
            'shipping_email' => 'rahul@example.com',
            'shipping_phone' => '9876543210',
            'shipping_address' => '123 MG Road',
            'shipping_city' => 'New Delhi',
            'shipping_state' => 'Delhi',
            'shipping_zip' => '110001',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => 2499,
            'total_price' => 2499,
        ]);

        $service = new ShiprocketService();
        $result = $service->createShipment($order->load('items.product'));

        $this->assertTrue($result['success']);
        $this->assertEquals(998877, $result['order_id']);
        $this->assertEquals(554433, $result['shipment_id']);

        $order->refresh();
        $this->assertEquals('998877', $order->shiprocket_order_id);
        $this->assertEquals('554433', $order->shiprocket_shipment_id);
        $this->assertEquals('AWB123456789', $order->shiprocket_awb_code);
    }
}
