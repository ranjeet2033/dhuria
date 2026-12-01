<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DelhiveryIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private function seedDelhiverySettings(bool $sandbox = false): void
    {
        Setting::create(['key' => 'delhivery_api_token', 'value' => 'delhivery_test_token_999']);
        Setting::create(['key' => 'delhivery_pickup_location', 'value' => 'Dhuria_Warehouse_Delhi']);
        Setting::create(['key' => 'delhivery_pickup_address', 'value' => 'Plot 10, Delhi']);
        Setting::create(['key' => 'delhivery_pickup_city', 'value' => 'New Delhi']);
        Setting::create(['key' => 'delhivery_pickup_pin', 'value' => '110001']);
        Setting::create(['key' => 'delhivery_pickup_phone', 'value' => '9318445297']);
        Setting::create(['key' => 'delhivery_sandbox', 'value' => $sandbox ? '1' : '0']);
    }

    private function createOrder(string $paymentMethod = 'cod'): Order
    {
        $cat = Category::create(['name' => 'Ayurveda', 'slug' => 'ayurveda', 'is_active' => true]);
        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Pilecurex Kit',
            'slug' => 'pilecurex-kit',
            'hsn_code' => '30049011',
            'price' => 2699.00,
            'quantity' => 20,
            'weight' => 0.45,
            'length' => 15,
            'width' => 10,
            'height' => 8,
            'is_active' => true,
        ]);

        $order = Order::create([
            'order_number' => 'ORD-DLV-001',
            'total_amount' => 2699.00,
            'status' => 'processing',
            'payment_status' => $paymentMethod === 'cod' ? 'pending' : 'completed',
            'payment_method' => $paymentMethod,
            'delivery_type' => 'online_delivery',
            'shipping_name' => 'Amit Verma',
            'shipping_email' => 'amit@example.com',
            'shipping_phone' => '+91 9876543210',
            'shipping_address' => '45 Civil Lines',
            'shipping_city' => 'Jaipur',
            'shipping_state' => 'Rajasthan',
            'shipping_zip' => '302006',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => 2699.00,
            'total_price' => 2699.00,
        ]);

        return $order;
    }

    public function test_delhivery_pincode_serviceability_endpoint(): void
    {
        $this->seedDelhiverySettings();

        Http::fake([
            'https://track.delhivery.com/c/api/pin-codes/json/*' => Http::response([
                'delivery_codes' => [
                    [
                        'postal_code' => [
                            'pin' => 302006,
                            'pre_paid' => 'Y',
                            'cod' => 'Y',
                            'pickup' => 'Y',
                            'district' => 'Jaipur',
                            'state_code' => 'RJ',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->getJson('/api/delhivery/serviceability?pincode=302006');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'serviceable' => true,
                    'pincode' => '302006',
                    'prepaid' => true,
                    'cod' => true,
                    'city' => 'Jaipur',
                    'state' => 'RJ',
                ],
            ]);
    }

    public function test_admin_can_dispatch_order_via_onedelhivery_and_track_pickup_cancel(): void
    {
        $this->seedDelhiverySettings(true);
        $admin = User::factory()->create(['is_admin' => true, 'is_active' => true]);
        $order = $this->createOrder('cod');

        Http::fake([
            'https://staging-express.delhivery.com/api/cmu/create.json' => Http::response([
                'success' => true,
                'packages' => [
                    [
                        'refnum' => 'ORD-DLV-001',
                        'waybill' => 'DLV4100112003',
                        'status' => 'Success',
                        'remarks' => [],
                    ],
                ],
            ], 200),
            'https://staging-express.delhivery.com/api/v1/packages/json/*' => Http::response([
                'ShipmentData' => [
                    [
                        'Shipment' => [
                            'AWB' => 'DLV4100112003',
                            'ReferenceNo' => 'ORD-DLV-001',
                            'Status' => [
                                'Status' => 'In Transit',
                                'StatusType' => 'UD',
                                'Instructions' => 'Shipment arrived at Jaipur Hub',
                                'ScannedLocation' => 'Jaipur Hub',
                            ],
                            'Scans' => [],
                        ],
                    ],
                ],
            ], 200),
            'https://staging-express.delhivery.com/fm/request/new/' => Http::response([
                'success' => true,
                'pickup_id' => 'PKP998877',
                'message' => 'Pickup scheduled successfully',
            ], 200),
            'https://staging-express.delhivery.com/api/p/edit' => Http::response([
                'status' => true,
            ], 200),
        ]);

        // 1. Dispatch / Manifest shipment
        $createRes = $this->actingAs($admin)->post(route('admin.orders.delhivery.create', $order->id));
        $createRes->assertRedirect();
        $createRes->assertSessionHas('success');

        Http::assertSent(function ($request) {
            if (!str_contains($request->url(), '/api/cmu/create.json')) {
                return false;
            }
            $hasAuth = $request->hasHeader('Authorization', 'Token delhivery_test_token_999');
            $body = $request->body();
            return $hasAuth
                && str_starts_with($body, 'format=json&data=')
                && str_contains(rawurldecode($body), '"payment_mode":"COD"')
                && str_contains(rawurldecode($body), '"weight":450');
        });

        $order->refresh();
        $this->assertEquals('DLV4100112003', $order->delhivery_waybill);
        $this->assertEquals('Manifested', $order->delhivery_status);
        $this->assertEquals('shipped', $order->status);

        // 2. Track live status
        $trackRes = $this->actingAs($admin)->get(route('admin.orders.delhivery.track', $order->id));
        $trackRes->assertRedirect();
        $trackRes->assertSessionHas('success');
        $this->assertEquals('In Transit', $order->fresh()->delhivery_status);

        // 3. Schedule Pickup
        $pickupRes = $this->actingAs($admin)->post(route('admin.orders.delhivery.pickup', $order->id));
        $pickupRes->assertRedirect();
        $pickupRes->assertSessionHas('success');
        $this->assertEquals('PKP998877', $order->fresh()->delhivery_pickup_id);

        // 4. Cancel Shipment
        $cancelRes = $this->actingAs($admin)->post(route('admin.orders.delhivery.cancel', $order->id));
        $cancelRes->assertRedirect();
        $cancelRes->assertSessionHas('success');
        $this->assertEquals('Cancelled', $order->fresh()->delhivery_status);
    }

    public function test_delhivery_handles_manifestation_error_cleanly(): void
    {
        $this->seedDelhiverySettings();
        $admin = User::factory()->create(['is_admin' => true, 'is_active' => true]);
        $order = $this->createOrder('prepaid');

        Http::fake([
            'https://track.delhivery.com/api/cmu/create.json' => Http::response([
                'success' => false,
                'packages' => [
                    [
                        'refnum' => 'ORD-DLV-001',
                        'waybill' => '',
                        'status' => 'Fail',
                        'remarks' => ['Insufficient balance in Delhivery wallet'],
                    ],
                ],
            ], 200),
        ]);

        $res = $this->actingAs($admin)->post(route('admin.orders.delhivery.create', $order->id));
        $res->assertRedirect();
        $res->assertSessionHas('error', 'OneDelhivery Error: Insufficient balance in Delhivery wallet');
        $this->assertNull($order->fresh()->delhivery_waybill);
    }
}
