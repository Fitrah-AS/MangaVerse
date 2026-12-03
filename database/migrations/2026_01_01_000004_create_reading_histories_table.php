<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('provider', 32);
            $table->string('external_id', 128);
            $table->string('comic_title', 255);
            $table->string('cover_url', 500)->nullable();
            $table->string('comic_type', 32)->default('manga');
            $table->string('chapter_id', 128);
            $table->string('chapter_number', 32)->nullable();
            $table->string('chapter_title', 255)->nullable();
            $table->unsignedInteger('last_page')->default(1);
            $table->unsignedInteger('total_pages')->nullable();
            $table->timestamp('last_read_at')->useCurrent()->index();
            $table->timestamps();

            $table->unique(['user_id', 'provider', 'external_id'], 'reading_histories_user_comic_unique');
            $table->index(['user_id', 'last_read_at'], 'reading_histories_user_recent_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_histories');
    }
};
