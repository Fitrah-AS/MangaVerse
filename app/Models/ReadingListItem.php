<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingListItem extends Model
{
    protected $fillable = [
        'reading_list_id',
        'provider',
        'external_id',
        'comic_title',
        'cover_url',
        'comic_type',
        'sort_order',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function readingList(): BelongsTo
    {
        return $this->belongsTo(ReadingList::class);
    }
}
