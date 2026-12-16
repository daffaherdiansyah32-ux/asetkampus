<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_default_to_peminjam_and_roles_use_title_case(): void
    {
        $peminjam = User::factory()->create();
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam->refresh();

        $this->assertSame('Peminjam', $peminjam->role);
        $this->assertTrue($peminjam->isPeminjam());
        $this->assertFalse($peminjam->isAdmin());
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Schema::hasIndex('users', ['role']));
    }
}
