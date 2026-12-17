<?php

namespace App\Services;

use App\Models\Aset;
use App\Models\Perawatan;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class AsetService
{
    public function store(array $attributes, ?UploadedFile $foto): Aset
    {
        $attributes['status'] = Aset::statusFromCondition($attributes['kondisi']);
        $fotoPath = $this->storePhoto($foto);

        if ($fotoPath !== null) {
            $attributes['foto_path'] = $fotoPath;
        }

        try {
            return Aset::create($attributes);
        } catch (Throwable $exception) {
            if ($fotoPath !== null) {
                Storage::disk('public')->delete($fotoPath);
            }

            throw $exception;
        }
    }

    public function update(Aset $aset, array $attributes, ?UploadedFile $foto): bool
    {
        $fotoBaru = $this->storePhoto($foto);
        $fotoLama = null;

        try {
            $updated = DB::transaction(function () use ($aset, $attributes, $fotoBaru, &$fotoLama) {
                $aset = Aset::whereKey($aset->id)->lockForUpdate()->firstOrFail();
                $sedangDipinjam = $aset->peminjaman()
                    ->whereIn('status', ['disetujui', 'dipinjam'])
                    ->exists();

                if ($sedangDipinjam && $attributes['kondisi'] !== $aset->kondisi) {
                    return false;
                }

                $kondisiLama = $aset->kondisi;
                $kondisiBaru = $attributes['kondisi'];
                $attributes['status'] = $sedangDipinjam
                    ? 'dipinjam'
                    : Aset::statusFromCondition($kondisiBaru);

                if ($fotoBaru !== null) {
                    $fotoLama = $aset->foto_path;
                    $attributes['foto_path'] = $fotoBaru;
                }

                $aset->update($attributes);

                if ($kondisiLama !== $kondisiBaru) {
                    Perawatan::create([
                        'aset_id' => $aset->id,
                        'user_id' => auth()->id(),
                        'jenis' => 'perubahan_kondisi',
                        'kondisi_sebelum' => $kondisiLama,
                        'kondisi_sesudah' => $kondisiBaru,
                        'tanggal' => now()->toDateString(),
                        'deskripsi' => 'Perubahan kondisi aset melalui pengelolaan inventaris.',
                        'biaya' => 0,
                    ]);
                }

                return true;
            });
        } catch (Throwable $exception) {
            if ($fotoBaru !== null) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $exception;
        }

        if (! $updated) {
            if ($fotoBaru !== null) {
                Storage::disk('public')->delete($fotoBaru);
            }

            return false;
        }

        if ($fotoBaru !== null && $fotoLama !== null) {
            $this->deletePhoto($fotoLama);
        }

        return true;
    }

    public function destroy(Aset $aset): bool
    {
        $result = DB::transaction(function () use ($aset) {
            $aset = Aset::whereKey($aset->id)->lockForUpdate()->firstOrFail();

            if ($aset->peminjaman()->exists() || $aset->perawatan()->exists()) {
                return ['deleted' => false, 'foto_path' => null];
            }

            $fotoPath = $aset->foto_path;
            $aset->delete();

            return ['deleted' => true, 'foto_path' => $fotoPath];
        });

        if ($result['foto_path'] !== null) {
            $this->deletePhoto($result['foto_path']);
        }

        return $result['deleted'];
    }

    private function storePhoto(?UploadedFile $foto): ?string
    {
        if ($foto === null) {
            return null;
        }

        $path = $foto->store('foto-aset', 'public');

        if (! is_string($path)) {
            throw new RuntimeException('Foto aset gagal disimpan.');
        }

        return $path;
    }

    private function deletePhoto(string $path): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($path) && ! $disk->delete($path)) {
            throw new RuntimeException('Foto aset gagal dihapus.');
        }
    }
}
