<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function preference(): HasOne
    {
        return $this->hasOne(UserPreference::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class)->latest();
    }

    public function readingHistories(): HasMany
    {
        return $this->hasMany(ReadingHistory::class)->orderByDesc('last_read_at');
    }

    public function readingLists(): HasMany
    {
        return $this->hasMany(ReadingList::class)->latest();
    }

    public function comicComments(): HasMany
    {
        return $this->hasMany(ComicComment::class)->latest();
    }
}
