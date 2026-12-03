<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->string('provider_code', 32)->index();
            $table->string('action', 50)->index();
            $table->string('endpoint', 255);
            $table->enum('status', ['success', 'failed', 'rate_limited'])->index();
            $table->unsignedSmallInteger('http_status')->nullable();
            $table->unsignedInteger('duration_ms')->default(0);
            $table->string('error_summary', 500)->nullable();
            $table->json('context_json')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['provider_code', 'created_at'], 'api_sync_logs_provider_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_sync_logs');
    }
};
