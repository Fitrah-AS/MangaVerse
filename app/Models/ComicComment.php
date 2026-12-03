<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComicComment extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'external_id',
        'comic_title',
        'rating',
        'body',
        'is_spoiler',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_spoiler' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeForComic(Builder $query, string $provider, string $externalId): Builder
    {
        return $query->where('provider', $provider)
            ->where('external_id', $externalId);
    }
}
