<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApiProvider extends Model
{
    protected $fillable = [
        'code',
        'name',
        'base_url',
        'is_enabled',
        'compliance_approved',
        'supports_reading',
        'priority',
        'rate_limit_per_minute',
        'cache_ttl_seconds',
        'timeout_seconds',
        'last_status',
        'last_checked_at',
        'last_error',
        'compliance_notes',
        'config_json',
    ];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'compliance_approved' => 'boolean',
            'supports_reading' => 'boolean',
            'priority' => 'integer',
            'rate_limit_per_minute' => 'integer',
            'cache_ttl_seconds' => 'integer',
            'timeout_seconds' => 'integer',
            'last_checked_at' => 'datetime',
            'config_json' => 'array',
        ];
    }

    public function syncLogs(): HasMany
    {
        return $this->hasMany(ApiSyncLog::class, 'provider_code', 'code')->latest('created_at');
    }

    public function scopeOperational(Builder $query): Builder
    {
        return $query->where('is_enabled', true)
            ->where('compliance_approved', true)
            ->orderBy('priority');
    }

    public function isOperational(): bool
    {
        return $this->is_enabled && $this->compliance_approved;
    }
}
