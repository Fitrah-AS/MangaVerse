<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('provider', 32);
            $table->string('external_id', 128);
            $table->string('comic_title', 255);
            $table->string('cover_url', 500)->nullable();
            $table->string('comic_type', 32)->default('manga');
            $table->string('comic_status', 32)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'provider', 'external_id'], 'bookmarks_user_comic_unique');
            $table->index(['provider', 'external_id'], 'bookmarks_provider_external_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
