<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('local_comics', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 140)->unique();
            $table->string('title', 255);
            $table->json('alt_titles_json')->nullable();
            $table->text('synopsis')->nullable();
            $table->string('cover_path', 500)->nullable();
            $table->enum('comic_type', ['manga', 'manhwa', 'manhua'])->default('manga')->index();
            $table->enum('status', ['ongoing', 'completed', 'hiatus', 'cancelled'])->default('ongoing')->index();
            $table->unsignedSmallInteger('release_year')->nullable();
            $table->decimal('rating', 3, 2)->nullable();
            $table->json('genres_json')->nullable();
            $table->json('authors_json')->nullable();
            $table->json('artists_json')->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('local_chapters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('local_comic_id')->constrained('local_comics')->cascadeOnDelete();
            $table->string('chapter_number', 32);
            $table->string('volume', 32)->nullable();
            $table->string('title', 255)->nullable();
            $table->string('language', 10)->default('id');
            $table->string('scanlation_group', 150)->default('MangaVerse Studio');
            $table->boolean('is_published')->default(true)->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['local_comic_id', 'is_published'], 'local_chapters_comic_pub_idx');
        });

        Schema::create('local_chapter_pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('local_chapter_id')->constrained('local_chapters')->cascadeOnDelete();
            $table->unsignedInteger('page_number');
            $table->string('image_path', 500);
            $table->timestamps();

            $table->index(['local_chapter_id', 'page_number'], 'local_chapter_pages_order_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('local_chapter_pages');
        Schema::dropIfExists('local_chapters');
        Schema::dropIfExists('local_comics');
    }
};
