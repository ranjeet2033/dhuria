<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('testimonials') && !Schema::hasColumn('testimonials', 'photo_path')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->string('photo_path')->nullable()->after('location');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('testimonials') && Schema::hasColumn('testimonials', 'photo_path')) {
            Schema::table('testimonials', function (Blueprint $table) {
                $table->dropColumn('photo_path');
            });
        }
    }
};
