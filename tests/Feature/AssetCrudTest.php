<?php

namespace Tests\Feature;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\User;
use Database\Seeders\KategoriLokasiSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AssetCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_asset_create_and_edit_forms_offer_seeded_category_and_location_choices(): void
    {
        $this->seed(KategoriLokasiSeeder::class);
        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::where('nama', 'Elektronik')->firstOrFail();
        $lokasi = Lokasi::where('kode_lokasi', 'LOK-GED-A-101')->firstOrFail();
        $aset = Aset::create([
            'kode_aset' => 'AST-CHOICES-01',
            'nama_aset' => 'Laptop Pilihan',
            'kategori_aset_id' => $kategori->id,
            'lokasi_id' => $lokasi->id,
            'kondisi' => 'baik',
        ]);

        $this->actingAs($admin)
            ->get(route('aset.create'))
            ->assertOk()
            ->assertSee('Elektronik')
            ->assertSee('Ruang Kelas 101');

        $this->get(route('aset.edit', $aset))
            ->assertOk()
            ->assertSee('Elektronik')
            ->assertSee('Ruang Kelas 101');
    }

    public function test_admin_can_create_update_search_and_delete_asset_with_photos(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);
        $data = [
            'kode_aset' => 'AST-CRUD-01',
            'nama_aset' => 'Laptop Kampus',
            'kategori_aset_id' => $kategori->id,
            'kondisi' => 'baik',
        ];

        $this->actingAs($admin)
            ->post(route('aset.store'), $data + [
                'foto' => $this->fakePng('laptop.png'),
            ])
            ->assertRedirect(route('aset.index'));

        $aset = Aset::where('kode_aset', $data['kode_aset'])->firstOrFail();
        $fotoLama = $aset->foto_path;
        $this->assertNotEmpty($fotoLama);
        Storage::disk('public')->assertExists($fotoLama);
        $this->assertSame('tersedia', $aset->status);

        $this->put(route('aset.update', $aset), array_merge($data, [
            'nama_aset' => 'Laptop Multimedia',
            'foto' => $this->fakePng('laptop-baru.png'),
        ]))
            ->assertRedirect(route('aset.index'));

        $aset->refresh();
        $fotoBaru = $aset->foto_path;
        $this->assertNotSame($fotoLama, $fotoBaru);
        $this->assertSame('Laptop Multimedia', $aset->nama_aset);
        Storage::disk('public')->assertMissing($fotoLama);
        Storage::disk('public')->assertExists($fotoBaru);

        $this->get(route('aset.index', ['search' => 'Multimedia']))
            ->assertOk()
            ->assertSee('Laptop Multimedia');

        $this->delete(route('aset.destroy', $aset))
            ->assertRedirect(route('aset.index'));

        $this->assertDatabaseMissing('aset', ['id' => $aset->id]);
        Storage::disk('public')->assertMissing($fotoBaru);
    }

    public function test_asset_upload_rejects_non_image_files(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);
        $kategori = KategoriAset::create(['nama' => 'Elektronik']);

        $this->actingAs($admin)
            ->from(route('aset.create'))
            ->post(route('aset.store'), [
                'kode_aset' => 'AST-BAD-FILE',
                'nama_aset' => 'Berkas tidak valid',
                'kategori_aset_id' => $kategori->id,
                'kondisi' => 'baik',
                'foto' => UploadedFile::fake()->create('payload.svg', 20, 'image/svg+xml'),
            ])
            ->assertRedirect(route('aset.create'))
            ->assertSessionHasErrors('foto');

        $this->assertDatabaseMissing('aset', ['kode_aset' => 'AST-BAD-FILE']);
    }

    public function test_admin_can_create_show_search_update_and_delete_category(): void
    {
        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)
            ->post(route('kategori.store'), [
                'nama' => 'Perangkat Audio',
                'deskripsi' => 'Peralatan suara kampus.',
            ])
            ->assertRedirect(route('kategori.index'));

        $kategori = KategoriAset::where('nama', 'Perangkat Audio')->firstOrFail();

        $this->get(route('kategori.show', $kategori))
            ->assertOk()
            ->assertSee('Perangkat Audio');

        $this->get(route('kategori.index', ['search' => 'suara']))
            ->assertOk()
            ->assertSee('Perangkat Audio');

        $this->put(route('kategori.update', $kategori), [
            'nama' => 'Audio dan Video',
            'deskripsi' => 'Peralatan presentasi kampus.',
        ])->assertRedirect(route('kategori.index'));

        $this->assertDatabaseHas('kategori_aset', [
            'id' => $kategori->id,
            'nama' => 'Audio dan Video',
        ]);

        $this->delete(route('kategori.destroy', $kategori))
            ->assertRedirect(route('kategori.index'));

        $this->assertDatabaseMissing('kategori_aset', ['id' => $kategori->id]);
    }

    private function fakePng(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR4nGNgYAAAAAMAASsJTYQAAAAASUVORK5CYII=')
        );
    }
}
