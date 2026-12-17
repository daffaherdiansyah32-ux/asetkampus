<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class AsetResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode_aset' => $this->kode_aset,
            'nama_aset' => $this->nama_aset,
            'kategori' => $this->whenLoaded('kategori', fn () => [
                'id' => $this->kategori->id,
                'nama' => $this->kategori->nama,
            ]),
            'lokasi' => $this->whenLoaded('lokasi', fn () => $this->lokasi ? [
                'id' => $this->lokasi->id,
                'nama' => $this->lokasi->nama_lokasi,
            ] : null),
            'merk' => $this->merk,
            'deskripsi' => $this->deskripsi,
            'kondisi' => $this->kondisi,
            'status' => $this->status,
            'foto_url' => $this->foto_path
                ? Storage::disk('public')->url($this->foto_path)
                : null,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
