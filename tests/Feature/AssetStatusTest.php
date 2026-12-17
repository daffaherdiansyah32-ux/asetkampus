<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_inventory_pages_render_their_section_content(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->get(route('aset.index'))
            ->assertOk()
            ->assertSee('Data Aset Kampus');

        $this->actingAs($admin)
            ->get(route('aset.create'))
            ->assertOk()
            ->assertSee('Tambah Data Aset')
            ->assertSee('form-control');

        $this->actingAs($admin)
            ->get(route('perawatan.index'))
            ->assertOk()
            ->assertSee('Riwayat Perawatan Aset');
    }

    public function test_asset_status_is_derived_from_its_condition_when_created(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);

        $this->actingAs($admin)
            ->post(route('aset.store'), [
                'kode_aset' => 'AST-001',
                'nama_aset' => 'Laptop',
                'kategori_aset_id' => $kategori->id,
                'kondisi' => 'baik',
                'status' => 'dipinjam',
            ])
            ->assertRedirect(route('aset.index'));

        $this->assertDatabaseHas('aset', [
            'kode_aset' => 'AST-001',
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);
    }

    public function test_asset_condition_cannot_change_while_a_loan_is_active(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create();
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-002',
            'nama_aset' => 'Proyektor',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'aset_id' => $aset->id,
            'peminjam_id' => $peminjam->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            'status' => 'disetujui',
        ]);

        $this->actingAs($admin)
            ->put(route('aset.update', $aset), [
                'kode_aset' => $aset->kode_aset,
                'nama_aset' => $aset->nama_aset,
                'kategori_aset_id' => $kategori->id,
                'kondisi' => 'rusak',
                'status' => 'tersedia',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);
    }

    public function test_maintenance_cannot_change_an_asset_with_an_active_loan(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create();
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-003',
            'nama_aset' => 'Speaker',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'dipinjam',
        ]);

        Peminjaman::create([
            'aset_id' => $aset->id,
            'peminjam_id' => $peminjam->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            'status' => 'disetujui',
        ]);

        $this->actingAs($admin)
            ->from(route('perawatan.create'))
            ->post(route('perawatan.store'), [
                'aset_id' => $aset->id,
                'jenis' => 'perbaikan',
                'kondisi_sesudah' => 'baik',
                'tanggal' => now()->toDateString(),
                'biaya' => 0,
            ])
            ->assertRedirect(route('perawatan.create'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('perawatan', 0);
        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'status' => 'dipinjam',
        ]);
    }
}
