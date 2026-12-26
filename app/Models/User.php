<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public const ROLE_PESERTA = 'peserta';
    public const ROLE_PANITIA = 'panitia';

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function peserta(): HasOne
    {
        return $this->hasOne(Peserta::class);
    }

    public function isPanitia(): bool
    {
        return $this->role === self::ROLE_PANITIA;
    }

    public function isPeserta(): bool
    {
        return $this->role === self::ROLE_PESERTA;
    }

    public function homeUrl(): string
    {
        return $this->isPanitia() ? route('panitia.dashboard') : route('dashboard');
    }
}