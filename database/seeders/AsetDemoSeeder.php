<?php

namespace Database\Seeders;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AsetDemoSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = KategoriAset::firstOrCreate(
            ['nama' => 'Peralatan Akademik'],
            ['deskripsi' => 'Perangkat untuk mendukung kegiatan akademik kampus.']
        );

        $lokasi = Lokasi::firstOrCreate(
            ['kode_lokasi' => 'DEMO-RUANG-01'],
            [
                'nama_lokasi' => 'Ruang Inventaris',
                'gedung' => 'Gedung Utama',
                'ruangan' => 'Gudang',
                'keterangan' => 'Lokasi contoh untuk data demo.',
            ]
        );

        $asetContoh = [
            [
                'kode_aset' => 'DEMO-AS-001',
                'nama_aset' => 'Laptop ASUS TUF Gaming A15',
                'merk' => 'ASUS',
                'deskripsi' => 'Laptop contoh untuk presentasi dan kegiatan akademik.',
                'foto_path' => 'foto-aset/laptop-presentasi.jpg',
            ],
            [
                'kode_aset' => 'DEMO-AS-002',
                'nama_aset' => 'Proyektor InFocus IN34',
                'merk' => 'InFocus',
                'deskripsi' => 'Proyektor contoh untuk ruang kelas dan seminar.',
                'foto_path' => 'foto-aset/proyektor-portabel.jpg',
            ],
            [
                'kode_aset' => 'DEMO-AS-003',
                'nama_aset' => 'Kamera Digital 12 MP',
                'merk' => 'Vmotal',
                'deskripsi' => 'Kamera contoh untuk dokumentasi kegiatan kampus.',
                'foto_path' => 'foto-aset/kamera-dokumentasi.jpg',
            ],
        ];

        foreach ($asetContoh as $data) {
            if (! Storage::disk('public')->exists($data['foto_path'])) {
                throw new RuntimeException("Foto aset tidak ditemukan: {$data['foto_path']}");
            }

            $aset = Aset::firstOrCreate(
                ['kode_aset' => $data['kode_aset']],
                [
                    ...$data,
                    'kategori_aset_id' => $kategori->id,
                    'lokasi_id' => $lokasi->id,
                    'kondisi' => 'baik',
                    'status' => 'tersedia',
                ]
            );

            $updates = [];

            if (! $aset->foto_path) {
                $updates['foto_path'] = $data['foto_path'];
            }

            if ($aset->merk === 'Demo') {
                $updates['nama_aset'] = $data['nama_aset'];
                $updates['merk'] = $data['merk'];
            }

            if ($updates) {
                $aset->update($updates);
            }
        }
    }
}
