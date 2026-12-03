<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_preferences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->enum('reading_mode', ['vertical', 'paged'])->default('vertical');
            $table->enum('image_quality', ['data', 'data-saver'])->default('data');
            $table->string('preferred_language', 10)->default('en');
            $table->enum('default_comic_type', ['all', 'manga', 'manhwa', 'manhua'])->default('all');
            $table->enum('content_filter', ['safe', 'all'])->default('safe');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_preferences');
    }
};
