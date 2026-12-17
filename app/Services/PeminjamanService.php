<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\Perawatan;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PeminjamanService
{
    public function store(User $peminjam, array $attributes): Peminjaman
    {
        return DB::transaction(function () use ($peminjam, $attributes) {
            $aset = Aset::whereKey($attributes['aset_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($aset->status !== 'tersedia' || $aset->kondisi !== 'baik') {
                abort(422, 'Aset tidak tersedia untuk dipinjam.');
            }

            $adaPengajuan = Peminjaman::where('aset_id', $aset->id)
                ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
                ->exists();

            if ($adaPengajuan) {
                abort(422, 'Aset sedang dalam proses peminjaman.');
            }

            return Peminjaman::create([
                'aset_id' => $aset->id,
                'peminjam_id' => $peminjam->id,
                'tanggal_pinjam' => $attributes['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $attributes['tanggal_rencana_kembali'],
                'tujuan' => $attributes['tujuan'] ?? null,
                'status' => 'menunggu',
            ]);
        });
    }

    public function approve(Peminjaman $peminjaman, User $admin): Peminjaman
    {
        return DB::transaction(function () use ($peminjaman, $admin) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            $aset = Aset::whereKey($peminjaman->aset_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'menunggu') {
                abort(422, 'Pengajuan ini sudah diproses.');
            }

            if ($aset->status !== 'tersedia' || $aset->kondisi !== 'baik') {
                abort(422, 'Aset tidak tersedia atau kondisinya tidak baik.');
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'disetujui_oleh' => $admin->id,
            ]);

            $aset->update(['status' => 'dipinjam']);

            return $peminjaman->fresh(['aset', 'peminjam', 'admin']);
        });
    }

    public function reject(Peminjaman $peminjaman, User $admin, string $catatan): bool
    {
        return DB::transaction(function () use ($peminjaman, $admin, $catatan) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'menunggu') {
                return false;
            }

            $peminjaman->update([
                'status' => 'ditolak',
                'disetujui_oleh' => $admin->id,
                'catatan_admin' => $catatan,
            ]);

            return true;
        });
    }

    public function processReturn(Peminjaman $peminjaman, User $user, array $attributes): Peminjaman
    {
        return DB::transaction(function () use ($peminjaman, $user, $attributes) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            $aset = Aset::whereKey($peminjaman->aset_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($peminjaman->status, ['disetujui', 'dipinjam'], true)) {
                abort(422, 'Peminjaman belum dapat dikembalikan.');
            }

            $kondisiLama = $aset->kondisi;
            $kondisiBaru = $attributes['kondisi'];

            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
            ]);

            $aset->update([
                'kondisi' => $kondisiBaru,
                'status' => Aset::statusFromCondition($kondisiBaru),
            ]);

            Perawatan::create([
                'aset_id' => $aset->id,
                'user_id' => $user->id,
                'peminjaman_id' => $peminjaman->id,
                'jenis' => 'perubahan_kondisi',
                'kondisi_sebelum' => $kondisiLama,
                'kondisi_sesudah' => $kondisiBaru,
                'tanggal' => now()->toDateString(),
                'deskripsi' => $attributes['deskripsi']
                    ?? 'Pemeriksaan kondisi setelah pengembalian.',
                'biaya' => 0,
            ]);

            return $peminjaman->fresh(['aset', 'peminjam', 'admin']);
        });
    }
}
