<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delhivery_waybill')) {
                $table->string('delhivery_waybill')->nullable()->after('shiprocket_awb_code');
            }
            if (!Schema::hasColumn('orders', 'delhivery_status')) {
                $table->string('delhivery_status')->nullable()->after('delhivery_waybill');
            }
            if (!Schema::hasColumn('orders', 'delhivery_pickup_id')) {
                $table->string('delhivery_pickup_id')->nullable()->after('delhivery_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = array_filter([
                Schema::hasColumn('orders', 'delhivery_waybill') ? 'delhivery_waybill' : null,
                Schema::hasColumn('orders', 'delhivery_status') ? 'delhivery_status' : null,
                Schema::hasColumn('orders', 'delhivery_pickup_id') ? 'delhivery_pickup_id' : null,
            ]);
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
