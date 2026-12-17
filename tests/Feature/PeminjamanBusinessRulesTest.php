<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanBusinessRulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_borrowing_is_blocked_for_assets_that_are_borrowed_or_damaged(): void
    {
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $assets = [
            ['AST-101', 'baik', 'dipinjam'],
            ['AST-102', 'rusak', 'rusak'],
        ];

        foreach ($assets as [$kode, $kondisi, $status]) {
            $aset = Aset::create([
                'kode_aset' => $kode,
                'nama_aset' => 'Aset '.$kode,
                'kategori_aset_id' => $kategori->id,
                'kondisi' => $kondisi,
                'status' => $status,
            ]);

            $this->actingAs($peminjam)
                ->post(route('peminjaman.store'), [
                    'aset_id' => $aset->id,
                    'tanggal_pinjam' => now()->toDateString(),
                    'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
                ])
                ->assertStatus(422);
        }

        $this->assertDatabaseCount('peminjaman', 0);
    }

    public function test_a_loan_requires_admin_approval_before_the_asset_is_marked_borrowed(): void
    {
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-103',
            'nama_aset' => 'Laptop',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $this->actingAs($peminjam)
            ->post(route('peminjaman.store'), [
                'aset_id' => $aset->id,
                'peminjam_id' => $admin->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            ])
            ->assertRedirect(route('peminjaman.index'));

        $peminjaman = Peminjaman::firstOrFail();
        $this->assertSame('menunggu', $peminjaman->status);
        $this->assertSame($peminjam->id, $peminjaman->peminjam_id);
        $this->assertNull($peminjaman->disetujui_oleh);
        $this->assertSame('tersedia', $aset->fresh()->status);

        $this->actingAs($peminjam)
            ->patch(route('peminjaman.setujui', $peminjaman))
            ->assertForbidden();

        $this->actingAs($admin)
            ->from(route('peminjaman.index'))
            ->patch(route('peminjaman.setujui', $peminjaman))
            ->assertRedirect(route('peminjaman.index'));

        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'disetujui',
            'disetujui_oleh' => $admin->id,
        ]);
        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'status' => 'dipinjam',
        ]);
    }

    public function test_borrowing_rejects_a_start_date_before_today_with_an_indonesian_message(): void
    {
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-DATE-01',
            'nama_aset' => 'Laptop',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $this->actingAs($peminjam)
            ->from(route('peminjaman.create'))
            ->post(route('peminjaman.store'), [
                'aset_id' => $aset->id,
                'tanggal_pinjam' => now()->subDay()->toDateString(),
                'tanggal_rencana_kembali' => now()->toDateString(),
            ])
            ->assertRedirect(route('peminjaman.create'))
            ->assertSessionHasErrors([
                'tanggal_pinjam' => 'Tanggal peminjaman tidak boleh sebelum hari ini.',
            ]);

        $this->assertDatabaseCount('peminjaman', 0);
    }

    public function test_asset_condition_changes_from_inventory_are_recorded_as_maintenance(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-104',
            'nama_aset' => 'Monitor',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $this->actingAs($admin)
            ->put(route('aset.update', $aset), [
                'kode_aset' => $aset->kode_aset,
                'nama_aset' => $aset->nama_aset,
                'kategori_aset_id' => $kategori->id,
                'kondisi' => 'rusak',
            ])
            ->assertRedirect(route('aset.index'));

        $this->assertDatabaseHas('perawatan', [
            'aset_id' => $aset->id,
            'jenis' => 'perubahan_kondisi',
            'kondisi_sebelum' => 'baik',
            'kondisi_sesudah' => 'rusak',
        ]);
    }

    public function test_condition_changes_from_maintenance_are_recorded(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-105',
            'nama_aset' => 'Printer',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'rusak',
            'status' => 'rusak',
        ]);

        $this->actingAs($admin)
            ->post(route('perawatan.store'), [
                'aset_id' => $aset->id,
                'jenis' => 'perbaikan',
                'kondisi_sesudah' => 'baik',
                'tanggal' => now()->toDateString(),
                'biaya' => 100000,
            ])
            ->assertRedirect(route('perawatan.index'));

        $this->assertDatabaseHas('perawatan', [
            'aset_id' => $aset->id,
            'jenis' => 'perbaikan',
            'kondisi_sebelum' => 'rusak',
            'kondisi_sesudah' => 'baik',
        ]);
        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);
    }

    public function test_condition_changes_on_return_are_recorded(): void
    {
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-106',
            'nama_aset' => 'Kamera',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);
        $peminjaman = Peminjaman::create([
            'aset_id' => $aset->id,
            'peminjam_id' => $peminjam->id,
            'disetujui_oleh' => $admin->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            'status' => 'disetujui',
        ]);

        $this->actingAs($peminjam)
            ->patch(route('peminjaman.kembalikan', $peminjaman), [
                'kondisi' => 'rusak',
                'deskripsi' => 'Rusak saat digunakan.',
            ])
            ->assertRedirect(route('peminjaman.index'));

        $this->assertDatabaseHas('perawatan', [
            'aset_id' => $aset->id,
            'peminjaman_id' => $peminjaman->id,
            'jenis' => 'perubahan_kondisi',
            'kondisi_sebelum' => 'baik',
            'kondisi_sesudah' => 'rusak',
        ]);
        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'kondisi' => 'rusak',
            'status' => 'rusak',
        ]);
    }
}
