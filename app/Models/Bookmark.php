<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bookmark extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'external_id',
        'comic_title',
        'cover_url',
        'comic_type',
        'comic_status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getCompositeKeyAttribute(): string
    {
        return "{$this->provider}:{$this->external_id}";
    }
}
