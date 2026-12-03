<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocalChapter extends Model
{
    protected $fillable = [
        'local_comic_id',
        'chapter_number',
        'volume',
        'title',
        'language',
        'scanlation_group',
        'is_published',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function comic(): BelongsTo
    {
        return $this->belongsTo(LocalComic::class, 'local_comic_id');
    }

    public function pages(): HasMany
    {
        return $this->hasMany(LocalChapterPage::class)->orderBy('page_number');
    }
}
