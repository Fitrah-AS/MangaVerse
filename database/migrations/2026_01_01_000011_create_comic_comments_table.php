<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comic_comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('provider', 32);
            $table->string('external_id', 120);
            $table->string('comic_title', 255)->nullable();
            $table->unsignedTinyInteger('rating')->nullable();
            $table->text('body');
            $table->boolean('is_spoiler')->default(false);
            $table->timestamps();

            $table->index(['provider', 'external_id', 'created_at'], 'comic_comments_target_date_idx');
            $table->index(['user_id', 'created_at'], 'comic_comments_user_date_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comic_comments');
    }
};
