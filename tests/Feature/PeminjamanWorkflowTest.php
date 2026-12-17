<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PeminjamanWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_processed_loan_cannot_be_rejected_again(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create();
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-004',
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

        $this->actingAs($admin)
            ->from(route('peminjaman.index'))
            ->patch(route('peminjaman.tolak', $peminjaman), [
                'catatan_admin' => 'Sudah diproses.',
            ])
            ->assertRedirect(route('peminjaman.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'disetujui',
        ]);
    }

    public function test_admin_can_reject_a_pending_loan_without_changing_asset_availability(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-REJECT-01',
            'nama_aset' => 'Kamera',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);
        $peminjaman = Peminjaman::create([
            'aset_id' => $aset->id,
            'peminjam_id' => $peminjam->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)
            ->patch(route('peminjaman.tolak', $peminjaman), [
                'catatan_admin' => 'Jadwal aset tidak tersedia.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('peminjaman', [
            'id' => $peminjaman->id,
            'status' => 'ditolak',
            'catatan_admin' => 'Jadwal aset tidak tersedia.',
            'disetujui_oleh' => $admin->id,
        ]);
        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'status' => 'tersedia',
        ]);
    }

    public function test_borrowers_cannot_access_another_users_loan(): void
    {
        $owner = User::factory()->create(['role' => 'Peminjam']);
        $otherBorrower = User::factory()->create(['role' => 'Peminjam']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-OWNER-01',
            'nama_aset' => 'Kamera Pemilik',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);
        $peminjaman = Peminjaman::create([
            'aset_id' => $aset->id,
            'peminjam_id' => $owner->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            'status' => 'menunggu',
        ]);

        $this->actingAs($otherBorrower)
            ->get(route('peminjaman.index'))
            ->assertOk()
            ->assertDontSee('Kamera Pemilik');

        $this->get(route('peminjaman.show', $peminjaman))->assertForbidden();
    }
}
