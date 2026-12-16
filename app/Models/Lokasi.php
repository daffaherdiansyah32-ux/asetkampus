<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    protected $table = 'lokasi';

    protected $fillable = [
        'kode_lokasi',
        'nama_lokasi',
        'gedung',
        'ruangan',
        'keterangan',
    ];

    public function aset(): HasMany
    {
        return $this->hasMany(Aset::class, 'lokasi_id');
    }
}
