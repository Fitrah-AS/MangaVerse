<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_list_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reading_list_id')->constrained('reading_lists')->cascadeOnDelete();
            $table->string('provider', 32);
            $table->string('external_id', 128);
            $table->string('comic_title', 255);
            $table->string('cover_url', 500)->nullable();
            $table->string('comic_type', 32)->default('manga');
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->unique(['reading_list_id', 'provider', 'external_id'], 'reading_list_items_unique_comic');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_list_items');
    }
};
