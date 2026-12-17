<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PeminjamanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'aset' => $this->whenLoaded('aset', fn () => [
                'id' => $this->aset->id,
                'kode_aset' => $this->aset->kode_aset,
                'nama_aset' => $this->aset->nama_aset,
            ]),
            'peminjam' => $this->whenLoaded('peminjam', fn () => [
                'id' => $this->peminjam->id,
                'nama' => $this->peminjam->name,
            ]),
            'admin' => $this->whenLoaded('admin', fn () => $this->admin ? [
                'id' => $this->admin->id,
                'nama' => $this->admin->name,
            ] : null),
            'tanggal_pinjam' => $this->tanggal_pinjam?->toDateString(),
            'tanggal_rencana_kembali' => $this->tanggal_rencana_kembali?->toDateString(),
            'tanggal_dikembalikan' => $this->tanggal_dikembalikan?->toDateString(),
            'tujuan' => $this->tujuan,
            'status' => $this->status,
            'catatan_admin' => $this->catatan_admin,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
