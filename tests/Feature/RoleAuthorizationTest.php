<?php

namespace Tests\Feature;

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

    public function test_peminjam_cannot_access_admin_inventory_routes(): void
    {
        $peminjam = User::factory()->create(['role' => 'Peminjam']);

        $this->actingAs($peminjam)
            ->get(route('aset.index'))
            ->assertForbidden();
    }
}
