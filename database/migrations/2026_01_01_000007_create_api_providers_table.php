<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_providers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->unique();
            $table->string('name', 100);
            $table->string('base_url', 255);
            $table->boolean('is_enabled')->default(false)->index();
            $table->boolean('compliance_approved')->default(false);
            $table->boolean('supports_reading')->default(false);
            $table->unsignedSmallInteger('priority')->default(10);
            $table->unsignedInteger('rate_limit_per_minute')->default(60);
            $table->unsignedInteger('cache_ttl_seconds')->default(900);
            $table->unsignedSmallInteger('timeout_seconds')->default(10);
            $table->enum('last_status', ['online', 'degraded', 'offline', 'disabled', 'unknown'])->default('unknown');
            $table->timestamp('last_checked_at')->nullable();
            $table->text('last_error')->nullable();
            $table->text('compliance_notes')->nullable();
            $table->json('config_json')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_providers');
    }
};
