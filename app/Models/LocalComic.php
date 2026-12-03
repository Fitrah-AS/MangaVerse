<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LocalComic extends Model
{
    protected $fillable = [
        'slug',
        'title',
        'alt_titles_json',
        'synopsis',
        'cover_path',
        'comic_type',
        'status',
        'release_year',
        'rating',
        'genres_json',
        'authors_json',
        'artists_json',
        'is_published',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'alt_titles_json' => 'array',
            'genres_json' => 'array',
            'authors_json' => 'array',
            'artists_json' => 'array',
            'release_year' => 'integer',
            'rating' => 'float',
            'is_published' => 'boolean',
        ];
    }

    public function chapters(): HasMany
    {
        return $this->hasMany(LocalChapter::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
