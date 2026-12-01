<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * OneDelhivery (Delhivery One) B2C Express API integration service.
 */
class DelhiveryService
{
    /**
     * Resolve Delhivery API credentials and base URL from Settings with config fallback.
     */
    protected function getConfig(): array
    {
        $token = Setting::get('delhivery_api_token') ?: config('services.delhivery.token');
        $pickupLocation = Setting::get('delhivery_pickup_location') ?: config('services.delhivery.pickup_location');
        $sandboxSetting = Setting::get('delhivery_sandbox');
        $isSandbox = $sandboxSetting !== null
            ? filter_var($sandboxSetting, FILTER_VALIDATE_BOOLEAN)
            : (bool) config('services.delhivery.sandbox', false);

        return [
            'token'           => trim((string) $token),
            'pickup_location' => trim((string) $pickupLocation),
            'pickup_address'  => Setting::get('delhivery_pickup_address') ?: Setting::get('site_address', 'New Delhi, India'),
            'pickup_city'     => Setting::get('delhivery_pickup_city') ?: 'New Delhi',
            'pickup_pin'      => Setting::get('delhivery_pickup_pin') ?: '110001',
            'pickup_phone'    => preg_replace('/\D+/', '', (string) (Setting::get('delhivery_pickup_phone') ?: Setting::get('site_phone', '9318445297'))),
            'seller_name'     => Setting::get('site_name', 'Dhuria'),
            'seller_gst'      => Setting::get('delhivery_seller_gst', ''),
            'base_url'        => $isSandbox ? 'https://staging-express.delhivery.com' : 'https://track.delhivery.com',
        ];
    }

    /**
     * Build an authenticated HTTP client for Delhivery endpoints.
     */
    protected function client(string $token): PendingRequest
    {
        return Http::withHeaders([
            'Authorization' => 'Token ' . $token,
            'Accept'        => 'application/json',
        ])->timeout(20);
    }

    /**
     * Require non-empty API token before making authenticated calls.
     */
    protected function requireToken(array $cfg): string
    {
        if (empty($cfg['token'])) {
            throw new \Exception('OneDelhivery API Token is not configured in Admin Settings.');
        }

        return $cfg['token'];
    }

    /**
     * Check pincode serviceability (Prepaid, COD, Pickup) via Delhivery Pin-Code API.
     */
    public function checkServiceability(string $pincode): array
    {
        $cfg = $this->getConfig();
        $token = $this->requireToken($cfg);
        $cleanPin = preg_replace('/\D+/', '', $pincode);

        if (strlen($cleanPin) !== 6) {
            throw new \Exception('Please enter a valid 6-digit pincode.');
        }

        $response = $this->client($token)->get("{$cfg['base_url']}/c/api/pin-codes/json/", [
            'filter_codes' => $cleanPin,
        ]);

        if (!$response->successful()) {
            Log::warning('Delhivery serviceability check failed: ' . $response->body());
            throw new \Exception('Unable to check pincode serviceability with OneDelhivery.');
        }

        $codes = $response->json('delivery_codes', []);
        if (empty($codes) || empty($codes[0]['postal_code'])) {
            return [
                'serviceable' => false,
                'pincode'     => $cleanPin,
                'prepaid'     => false,
                'cod'         => false,
                'pickup'      => false,
                'city'        => null,
                'state'       => null,
            ];
        }

        $pc = $codes[0]['postal_code'];

        return [
            'serviceable' => true,
            'pincode'     => (string) ($pc['pin'] ?? $cleanPin),
            'prepaid'     => ($pc['pre_paid'] ?? 'N') === 'Y',
            'cod'         => ($pc['cod'] ?? 'N') === 'Y',
            'pickup'      => ($pc['pickup'] ?? 'N') === 'Y',
            'city'        => $pc['district'] ?? $pc['city'] ?? null,
            'state'       => $pc['state_code'] ?? $pc['state'] ?? null,
        ];
    }

    /**
     * Manifest / create a B2C shipment in OneDelhivery and store the generated waybill.
     */
    public function createShipment(Order $order): array
    {
        $cfg = $this->getConfig();
        $token = $this->requireToken($cfg);

        if (empty($cfg['pickup_location'])) {
            throw new \Exception('OneDelhivery Pickup Location / Warehouse Name is not configured in Admin Settings.');
        }

        $order->loadMissing('items.product');

        $totalWeightKg = 0.0;
        $maxLength = 10;
        $maxWidth = 10;
        $maxHeight = 5;
        $totalQty = 0;
        $descriptions = [];
        $hsnCode = '';

        foreach ($order->items as $item) {
            $product = $item->product;
            $unitWeightKg = ($product && (float) $product->weight > 0) ? (float) $product->weight : 0.25;
            $totalWeightKg += $unitWeightKg * $item->quantity;
            $totalQty += (int) $item->quantity;
            $descriptions[] = $item->product_name . ' x' . $item->quantity;

            if ($product) {
                $maxLength = max($maxLength, (int) $product->length);
                $maxWidth  = max($maxWidth, (int) $product->width);
                $maxHeight = max($maxHeight, (int) $product->height);
                if (empty($hsnCode) && !empty($product->hsn_code)) {
                    $hsnCode = $product->hsn_code;
                }
            }
        }

        $weightGrams = max(100, (int) round($totalWeightKg * 1000));
        $isCod = strtolower((string) $order->payment_method) === 'cod';
        $totalAmount = (float) $order->total_amount;
        $cleanPhone = substr(preg_replace('/\D+/', '', (string) $order->shipping_phone), -10);

        $shipment = [
            'name'            => $order->shipping_name,
            'add'             => $order->shipping_address,
            'pin'             => preg_replace('/\D+/', '', (string) $order->shipping_zip),
            'city'            => $order->shipping_city,
            'state'           => $order->shipping_state,
            'country'         => 'India',
            'phone'           => $cleanPhone ?: $order->shipping_phone,
            'order'           => $order->order_number,
            'payment_mode'    => $isCod ? 'COD' : 'Prepaid',
            'cod_amount'      => $isCod ? $totalAmount : 0,
            'total_amount'    => $totalAmount,
            'products_desc'   => mb_substr(implode(', ', $descriptions) ?: 'Ayurvedic Wellness Products', 0, 200),
            'quantity'        => max(1, $totalQty),
            'weight'          => $weightGrams,
            'shipment_length' => $maxLength,
            'shipment_width'  => $maxWidth,
            'shipment_height' => $maxHeight,
            'seller_name'     => $cfg['seller_name'],
            'pickup_location' => $cfg['pickup_location'],
        ];

        if (!empty($hsnCode)) {
            $shipment['hsn_code'] = $hsnCode;
        }
        if (!empty($cfg['seller_gst'])) {
            $shipment['seller_gst_tin'] = $cfg['seller_gst'];
        }

        $payload = [
            'pickup_location' => [
                'name'    => $cfg['pickup_location'],
                'add'     => $cfg['pickup_address'],
                'city'    => $cfg['pickup_city'],
                'pin'     => $cfg['pickup_pin'],
                'country' => 'India',
                'phone'   => substr($cfg['pickup_phone'], -10) ?: '9318445297',
            ],
            'shipments' => [$shipment],
        ];

        Log::info('OneDelhivery Shipment Payload for #' . $order->order_number, $payload);

        $body = 'format=json&data=' . rawurlencode(json_encode($payload));

        $response = $this->client($token)
            ->withBody($body, 'application/x-www-form-urlencoded')
            ->post("{$cfg['base_url']}/api/cmu/create.json");

        if (!$response->successful()) {
            Log::error('OneDelhivery HTTP Error: ' . $response->body());
            throw new \Exception('OneDelhivery API HTTP ' . $response->status() . ': ' . ($response->json('rmk') ?? $response->json('error') ?? $response->body()));
        }

        $data = $response->json();
        $pkg = $data['packages'][0] ?? null;
        $waybill = $pkg['waybill'] ?? null;
        $pkgSuccess = ($data['success'] ?? false) || (strtolower((string) ($pkg['status'] ?? '')) === 'success');

        if (!$pkgSuccess || empty($waybill)) {
            $remarks = $pkg['remarks'] ?? [];
            $remarkText = is_array($remarks) ? implode('; ', $remarks) : (string) $remarks;
            $errMsg = $remarkText ?: ($data['rmk'] ?? $data['error'] ?? 'Unable to create shipment in OneDelhivery.');
            Log::error('OneDelhivery Manifestation Rejected: ' . $response->body());
            throw new \Exception($errMsg);
        }

        $updates = [
            'delhivery_waybill' => $waybill,
            'delhivery_status'  => 'Manifested',
        ];
        if (in_array($order->status, ['pending', 'processing'], true)) {
            $updates['status'] = 'shipped';
        }
        $order->update($updates);

        return [
            'success' => true,
            'waybill' => $waybill,
            'status'  => 'Manifested',
            'raw'     => $data,
        ];
    }

    /**
     * Track shipment status and scan history by Waybill number.
     */
    public function trackShipment(string $waybill): ?array
    {
        $cfg = $this->getConfig();
        $token = $this->requireToken($cfg);

        $response = $this->client($token)->get("{$cfg['base_url']}/api/v1/packages/json/", [
            'waybill' => $waybill,
            'token'   => $token,
        ]);

        if (!$response->successful()) {
            Log::warning('OneDelhivery tracking failed for ' . $waybill . ': ' . $response->body());
            return null;
        }

        $shipment = $response->json('ShipmentData.0.Shipment');
        if (empty($shipment)) {
            return null;
        }

        $statusObj = $shipment['Status'] ?? [];

        return [
            'waybill'         => $shipment['AWB'] ?? $waybill,
            'reference_no'    => $shipment['ReferenceNo'] ?? null,
            'status'          => $statusObj['Status'] ?? 'In Transit',
            'status_type'     => $statusObj['StatusType'] ?? null,
            'instructions'    => $statusObj['Instructions'] ?? null,
            'location'        => $statusObj['ScannedLocation'] ?? null,
            'status_datetime' => $statusObj['StatusDateTime'] ?? null,
            'scans'           => $shipment['Scans'] ?? [],
        ];
    }

    /**
     * Fetch packing slip / shipping label payload from OneDelhivery.
     */
    public function generatePackingSlip(string $waybill): ?array
    {
        $cfg = $this->getConfig();
        $token = $this->requireToken($cfg);

        $response = $this->client($token)->get("{$cfg['base_url']}/api/p/packing_slip", [
            'wbns' => $waybill,
            'pdf'  => 'true',
        ]);

        if (!$response->successful()) {
            Log::warning('OneDelhivery packing slip failed for ' . $waybill . ': ' . $response->body());
            return null;
        }

        return $response->json();
    }

    /**
     * Request courier pickup from registered OneDelhivery warehouse.
     */
    public function requestPickup(string $pickupDate, string $pickupTime = '14:00:00', int $expectedPackageCount = 1): array
    {
        $cfg = $this->getConfig();
        $token = $this->requireToken($cfg);

        if (empty($cfg['pickup_location'])) {
            throw new \Exception('OneDelhivery Pickup Location is not configured in Admin Settings.');
        }

        $response = $this->client($token)->post("{$cfg['base_url']}/fm/request/new/", [
            'pickup_location'        => $cfg['pickup_location'],
            'pickup_date'            => $pickupDate,
            'pickup_time'            => $pickupTime,
            'expected_package_count' => max(1, $expectedPackageCount),
        ]);

        if (!$response->successful()) {
            Log::error('OneDelhivery pickup request failed: ' . $response->body());
            throw new \Exception($response->json('message') ?? $response->json('error') ?? 'Unable to schedule OneDelhivery pickup.');
        }

        $data = $response->json();

        return [
            'success'   => true,
            'pickup_id' => $data['pickup_id'] ?? null,
            'message'   => $data['message'] ?? 'Pickup request created successfully.',
            'raw'       => $data,
        ];
    }

    /**
     * Cancel a manifested OneDelhivery shipment before pickup.
     */
    public function cancelShipment(string $waybill): array
    {
        $cfg = $this->getConfig();
        $token = $this->requireToken($cfg);

        $response = $this->client($token)->post("{$cfg['base_url']}/api/p/edit", [
            'waybill'      => $waybill,
            'cancellation' => true,
        ]);

        if (!$response->successful()) {
            Log::error('OneDelhivery cancellation failed for ' . $waybill . ': ' . $response->body());
            throw new \Exception($response->json('error') ?? $response->json('message') ?? 'Unable to cancel OneDelhivery shipment.');
        }

        return $response->json() ?? ['success' => true];
    }
}
