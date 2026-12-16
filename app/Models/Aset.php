<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aset extends Model
{
    protected $table = 'aset';

    protected $fillable = [
        'kode_aset',
        'nama_aset',
        'kategori_aset_id',
        'lokasi_id',
        'merk',
        'deskripsi',
        'kondisi',
        'status',
        'foto_path',
    ];

    public static function statusFromCondition(string $condition): string
    {
        return match ($condition) {
            'baik' => 'tersedia',
            'rusak' => 'rusak',
            'perlu_perawatan' => 'perawatan',
        };
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriAset::class, 'kategori_aset_id');
    }

    public function lokasi(): BelongsTo
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'aset_id');
    }

    public function perawatan(): HasMany
    {
        return $this->hasMany(Perawatan::class, 'aset_id');
    }
}
