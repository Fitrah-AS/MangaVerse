<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'reading_mode',
        'image_quality',
        'preferred_language',
        'default_comic_type',
        'content_filter',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
