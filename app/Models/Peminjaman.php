<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'aset_id',
        'peminjam_id',
        'disetujui_oleh',
        'tanggal_pinjam',
        'tanggal_rencana_kembali',
        'tanggal_dikembalikan',
        'tujuan',
        'status',
        'catatan_admin',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_rencana_kembali' => 'date',
        'tanggal_dikembalikan' => 'date',
    ];

    public function aset(): BelongsTo
    {
        return $this->belongsTo(Aset::class, 'aset_id');
    }

    public function peminjam(): BelongsTo
    {
        return $this->belongsTo(User::class, 'peminjam_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }
}
