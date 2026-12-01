<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('client_stories')) {
            Schema::create('client_stories', function (Blueprint $table) {
                $table->id();
                $table->string('type', 20)->default('video'); // 'video' or 'photo'
                $table->string('title')->nullable();
                $table->string('subtitle')->nullable();
                $table->string('media_path')->nullable();
                $table->string('video_url')->nullable();
                $table->string('thumbnail_path')->nullable();
                $table->integer('rating')->default(5);
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('client_stories');
    }
};
