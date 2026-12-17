<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    public function test_api_token_login_and_logout_revoke_the_current_token(): void
    {
        $user = User::factory()->create([
            'email' => 'api-user@example.test',
            'password' => 'correct-password',
            'role' => 'Peminjam',
        ]);

        $this->postJson('/api/v1/auth/token', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('success', false);

        $login = $this->postJson('/api/v1/auth/token', [
            'email' => $user->email,
            'password' => 'correct-password',
        ])->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.token_type', 'Bearer')
            ->assertJsonPath('data.user.id', $user->id);

        $token = $login->json('data.token');
        $this->assertIsString($token);

        $this->withApiToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->withApiToken($token)
            ->getJson('/api/v1/aset')
            ->assertUnauthorized()
            ->assertJsonPath('success', false);
    }

    public function test_api_returns_a_consistent_json_error_for_guests_and_invalid_input(): void
    {
        $this->getJson('/api/v1/aset')
            ->assertUnauthorized()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Autentikasi diperlukan.')
            ->assertJsonStructure(['success', 'message', 'data']);

        $admin = User::factory()->create(['role' => 'Admin']);
        $this->withApiToken($this->tokenFor($admin))
            ->postJson('/api/v1/aset', [])
            ->assertUnprocessable()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Validasi gagal.')
            ->assertJsonStructure(['data' => ['errors' => ['kode_aset', 'nama_aset']]]);
    }

    public function test_api_token_login_is_rate_limited(): void
    {
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->postJson('/api/v1/auth/token', [
                'email' => 'missing@example.test',
                'password' => 'invalid-password',
            ])->assertUnauthorized();
        }

        $this->postJson('/api/v1/auth/token', [
            'email' => 'missing@example.test',
            'password' => 'invalid-password',
        ])
            ->assertTooManyRequests()
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'Terlalu banyak permintaan.');
    }

    public function test_admin_can_manage_assets_and_borrowers_are_read_only(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $adminToken = $this->tokenFor($admin);

        $created =         $this->withApiToken($adminToken)
            ->postJson('/api/v1/aset', [
                'kode_aset' => 'API-AST-01',
                'nama_aset' => 'Laptop API',
                'kategori_aset_id' => $kategori->id,
                'kondisi' => 'baik',
            ])
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'tersedia');

        $asetId = $created->json('data.id');
        $peminjamToken = $this->tokenFor($peminjam);

        $this->withApiToken($peminjamToken)
            ->getJson('/api/v1/aset?search=Laptop')
            ->assertOk()
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.nama_aset', 'Laptop API');

        $this->withApiToken($peminjamToken)
            ->getJson('/api/v1/aset/'.$asetId)
            ->assertOk()
            ->assertJsonPath('data.kode_aset', 'API-AST-01');

        $this->withApiToken($peminjamToken)
            ->getJson('/api/v1/aset/999999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Data tidak ditemukan.');

        $blockedCreate = $this->withApiToken($peminjamToken)
            ->postJson('/api/v1/aset', [
                'kode_aset' => 'API-AST-02',
                'nama_aset' => 'Tidak diizinkan',
                'kategori_aset_id' => $kategori->id,
                'kondisi' => 'baik',
            ]);
        $blockedCreate
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withApiToken($adminToken)
            ->putJson('/api/v1/aset/'.$asetId, [
                'kode_aset' => 'API-AST-01',
                'nama_aset' => 'Laptop Diperbarui',
                'kategori_aset_id' => $kategori->id,
                'kondisi' => 'baik',
            ])
            ->assertOk()
            ->assertJsonPath('data.nama_aset', 'Laptop Diperbarui');

        $this->withApiToken($adminToken)
            ->deleteJson('/api/v1/aset/'.$asetId)
            ->assertOk()
            ->assertJsonPath('data.id', $asetId);

        $this->assertDatabaseMissing('aset', ['id' => $asetId]);
    }

    public function test_borrower_can_request_return_and_only_view_their_own_loans(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $penggunaLain = User::factory()->create(['role' => 'Peminjam']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'API-AST-LOAN',
            'nama_aset' => 'Kamera API',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
            'status' => 'tersedia',
        ]);

        $borrowerToken = $this->tokenFor($peminjam);
        $adminToken = $this->tokenFor($admin);

        $created = $this->withApiToken($borrowerToken)
            ->postJson('/api/v1/peminjaman', [
                'aset_id' => $aset->id,
                'peminjam_id' => $penggunaLain->id,
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'menunggu')
            ->assertJsonPath('data.peminjam.id', $peminjam->id);

        $peminjamanId = $created->json('data.id');

        $this->withApiToken($borrowerToken)
            ->postJson('/api/v1/peminjaman/'.$peminjamanId.'/persetujuan', [
                'status' => 'disetujui',
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withApiToken($adminToken)
            ->getJson('/api/v1/peminjaman')
            ->assertOk()
            ->assertJsonPath('data.pagination.total', 1);

        $this->withApiToken($borrowerToken)
            ->getJson('/api/v1/peminjaman')
            ->assertOk()
            ->assertJsonPath('data.items.0.id', $peminjamanId);

        $this->withApiToken($adminToken)
            ->postJson('/api/v1/peminjaman/'.$peminjamanId.'/persetujuan', [
                'status' => 'disetujui',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'disetujui');

        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'status' => 'dipinjam',
        ]);

        $this->withApiToken($borrowerToken)
            ->postJson('/api/v1/peminjaman/'.$peminjamanId.'/pengembalian', [
                'kondisi' => 'baik',
            ])
            ->assertForbidden()
            ->assertJsonPath('success', false);

        $this->withApiToken($adminToken)
            ->postJson('/api/v1/peminjaman/'.$peminjamanId.'/pengembalian', [
                'kondisi' => 'baik',
                'deskripsi' => 'Kondisi masih baik.',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'dikembalikan');

        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'status' => 'tersedia',
        ]);
        $this->assertDatabaseHas('perawatan', [
            'peminjaman_id' => $peminjamanId,
            'kondisi_sesudah' => 'baik',
        ]);

        $peminjamanLain = Peminjaman::create([
            'aset_id' => $aset->id,
            'peminjam_id' => $penggunaLain->id,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDay()->toDateString(),
            'status' => 'menunggu',
        ]);

        $this->withApiToken($borrowerToken)
            ->getJson('/api/v1/peminjaman')
            ->assertOk()
            ->assertJsonPath('data.pagination.total', 1)
            ->assertJsonPath('data.items.0.id', $peminjamanId);
    }

    public function test_admin_can_reject_a_loan_and_api_dashboard_returns_live_counts(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $peminjam = User::factory()->create(['role' => 'Peminjam']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $aset = Aset::create([
            'kode_aset' => 'API-AST-REJECT',
            'nama_aset' => 'Monitor API',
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

        $this->withApiToken($this->tokenFor($peminjam))
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('data.statistik.jumlah_aset', 1)
            ->assertJsonPath('data.statistik.aset_tersedia', 1)
            ->assertJsonPath('data.statistik.aset_dipinjam', 0)
            ->assertJsonPath('data.statistik.pengajuan_menunggu', 1)
            ->assertJsonPath('data.aset_terbaru.0.id', $aset->id);

        $this->withApiToken($this->tokenFor($admin))
            ->postJson('/api/v1/peminjaman/'.$peminjaman->id.'/persetujuan', [
                'status' => 'ditolak',
                'catatan_admin' => 'Jadwal tidak tersedia.',
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'ditolak');

        $this->assertDatabaseHas('aset', [
            'id' => $aset->id,
            'status' => 'tersedia',
        ]);
    }

    public function test_dashboard_api_accepts_the_authenticated_web_session(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin, 'web')
            ->getJson('/api/v1/dashboard')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.statistik.jumlah_aset', 0);
    }

    private function tokenFor(User $user): string
    {
        return $user->createToken('api-test')->plainTextToken;
    }

    private function withApiToken(string $token): static
    {
        $this->app['auth']->forgetGuards();

        return $this->withToken($token);
    }
}
