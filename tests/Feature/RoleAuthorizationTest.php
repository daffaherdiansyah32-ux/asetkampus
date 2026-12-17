<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_dispatches_users_to_their_role_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('dashboard.admin'));

        $this->actingAs($peminjam)
            ->get(route('dashboard'))
            ->assertRedirect(route('dashboard.peminjam'));
    }

    public function test_users_cannot_access_the_other_role_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);

        $this->actingAs($admin)
            ->get(route('dashboard.peminjam'))
            ->assertForbidden();

        $this->actingAs($peminjam)
            ->get(route('dashboard.admin'))
            ->assertForbidden();
    }

    public function test_peminjam_can_view_assets_but_cannot_manage_them(): void
    {
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'AST-READ-01',
            'nama_aset' => 'Laptop untuk dipinjam',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);

        $this->actingAs($peminjam)
            ->get(route('aset.index'))
            ->assertOk()
            ->assertSee('Laptop untuk dipinjam')
            ->assertDontSee('Tambah Aset')
            ->assertDontSee('Hapus');

        $this->get(route('aset.show', $aset))
            ->assertOk()
            ->assertSee('Laptop untuk dipinjam')
            ->assertDontSee('Edit');

        $this->get(route('aset.create'))->assertForbidden();
        $this->get(route('aset.edit', $aset))->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_for_role_protected_routes(): void
    {
        $this->get(route('aset.index'))
            ->assertRedirect(route('login'));

        $this->get(route('peminjaman.index'))
            ->assertRedirect(route('login'));
    }

    public function test_dashboard_navigation_and_loan_form_follow_the_user_role(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Kategori aset');

        $this->actingAs($peminjam)
            ->get(route('dashboard.peminjam'))
            ->assertOk()
            ->assertSee('Ajukan peminjaman')
            ->assertDontSee('Kategori aset');

        $this->actingAs($admin)
            ->get(route('peminjaman.create'))
            ->assertForbidden();
    }
}
