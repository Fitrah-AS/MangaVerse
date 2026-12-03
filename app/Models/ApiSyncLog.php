<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApiSyncLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'provider_code',
        'action',
        'endpoint',
        'status',
        'http_status',
        'duration_ms',
        'error_summary',
        'context_json',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'http_status' => 'integer',
            'duration_ms' => 'integer',
            'context_json' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public function provider(): BelongsTo
    {
        return $this->belongsTo(ApiProvider::class, 'provider_code', 'code');
    }
}
