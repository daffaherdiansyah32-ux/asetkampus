<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Database\Seeders\AdminSeeder;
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

    public function test_admin_seeder_assigns_admin_role_without_mass_assignment(): void
    {
        $previousEmail = getenv('ADMIN_EMAIL');
        $previousPassword = getenv('ADMIN_PASSWORD');
        putenv('ADMIN_EMAIL=admin-seeder@example.test');
        putenv('ADMIN_PASSWORD=secure-test-password');

        try {
            $this->seed(AdminSeeder::class);

            $admin = User::where('email', 'admin-seeder@example.test')->firstOrFail();

            $this->assertTrue($admin->isAdmin());
            $this->assertTrue(Hash::check('secure-test-password', $admin->password));
        } finally {
            $previousEmail === false
                ? putenv('ADMIN_EMAIL')
                : putenv('ADMIN_EMAIL='.$previousEmail);
            $previousPassword === false
                ? putenv('ADMIN_PASSWORD')
                : putenv('ADMIN_PASSWORD='.$previousPassword);
        }
    }
}
