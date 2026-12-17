<?php

namespace Database\Seeders;

use App\Models\KategoriAset;
use App\Models\Lokasi;
use Illuminate\Database\Seeder;

class KategoriLokasiSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            'Peralatan Akademik' => 'Perangkat untuk mendukung kegiatan akademik.',
            'Elektronik' => 'Perangkat elektronik kampus.',
            'Furniture' => 'Perabot dan perlengkapan ruangan.',
            'Peralatan Laboratorium' => 'Perangkat untuk kegiatan praktikum dan penelitian.',
            'Peralatan Olahraga' => 'Perlengkapan kegiatan olahraga kampus.',
            'Perlengkapan Kantor' => 'Perangkat untuk kegiatan administrasi.',
        ];

        foreach ($kategori as $nama => $deskripsi) {
            KategoriAset::firstOrCreate(
                ['nama' => $nama],
                ['deskripsi' => $deskripsi]
            );
        }

        $lokasi = [
            'DEMO-RUANG-01' => [
                'nama_lokasi' => 'Ruang Inventaris',
                'gedung' => 'Gedung Utama',
                'ruangan' => 'Gudang',
                'keterangan' => 'Lokasi contoh untuk inventaris kampus.',
            ],
            'LOK-GED-A-101' => [
                'nama_lokasi' => 'Ruang Kelas 101',
                'gedung' => 'Gedung A',
                'ruangan' => '101',
                'keterangan' => 'Ruang kelas lantai satu.',
            ],
            'LOK-GED-A-LAB' => [
                'nama_lokasi' => 'Laboratorium Komputer',
                'gedung' => 'Gedung A',
                'ruangan' => 'Lab Komputer',
                'keterangan' => 'Laboratorium untuk kegiatan praktikum.',
            ],
            'LOK-GED-B-201' => [
                'nama_lokasi' => 'Ruang Seminar 201',
                'gedung' => 'Gedung B',
                'ruangan' => '201',
                'keterangan' => 'Ruang seminar lantai dua.',
            ],
            'LOK-GED-C-GDG' => [
                'nama_lokasi' => 'Gudang Peralatan',
                'gedung' => 'Gedung C',
                'ruangan' => 'Gudang',
                'keterangan' => 'Penyimpanan perlengkapan kampus.',
            ],
        ];

        foreach ($lokasi as $kode => $data) {
            Lokasi::firstOrCreate(
                ['kode_lokasi' => $kode],
                $data
            );
        }
    }
}
