<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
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
        ];
    }

    // Relasi sebagai peminjam
    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'peminjam_id');
    }

    // Relasi sebagai admin yang menyetujui peminjaman
    public function persetujuanPeminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'disetujui_oleh');
    }

    // Relasi dengan riwayat perawatan
    public function perawatan(): HasMany
    {
        return $this->hasMany(Perawatan::class, 'user_id');
    }

    // Memeriksa apakah pengguna adalah admin
    public function isAdmin(): bool
    {
        return strtolower($this->role ?? '') === 'admin';
    }

    // Memeriksa apakah pengguna adalah peminjam
    public function isPeminjam(): bool
    {
        return strtolower($this->role ?? '') === 'peminjam';
    }
}
