<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingHistory extends Model
{
    protected $fillable = [
        'user_id',
        'provider',
        'external_id',
        'comic_title',
        'cover_url',
        'comic_type',
        'chapter_id',
        'chapter_number',
        'chapter_title',
        'last_page',
        'total_pages',
        'last_read_at',
    ];

    protected function casts(): array
    {
        return [
            'last_page' => 'integer',
            'total_pages' => 'integer',
            'last_read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getProgressPercentAttribute(): int
    {
        if (! $this->total_pages || $this->total_pages <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->last_page / $this->total_pages) * 100));
    }
}
