<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Models\Perawatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AsetController extends Controller
{
    // Menampilkan seluruh aset
    public function index()
    {
        $aset = Aset::with(['kategori', 'lokasi'])
            ->latest()
            ->paginate(10);

        return view('aset.index', compact('aset'));
    }

    // Menampilkan form tambah aset
    public function create()
    {
        $kategori = KategoriAset::all();
        $lokasi = Lokasi::all();

        return view('aset.create', compact('kategori', 'lokasi'));
    }

    // Menyimpan aset baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_aset' => 'required|string|max:50|unique:aset,kode_aset',
            'nama_aset' => 'required|string|max:150',
            'kategori_aset_id' => 'required|exists:kategori_aset,id',
            'lokasi_id' => 'nullable|exists:lokasi,id',
            'merk' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'kondisi' => 'required|in:baik,rusak,perlu_perawatan',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $validated['status'] = Aset::statusFromCondition($validated['kondisi']);

        if ($request->hasFile('foto')) {
            $validated['foto_path'] = $request->file('foto')
                ->store('foto-aset', 'public');
        }

        unset($validated['foto']);

        Aset::create($validated);

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    // Menampilkan detail aset
    public function show(Aset $aset)
    {
        $aset->load(['kategori', 'lokasi', 'peminjaman', 'perawatan']);

        return view('aset.show', compact('aset'));
    }

    // Menampilkan form edit aset
    public function edit(Aset $aset)
    {
        $kategori = KategoriAset::all();
        $lokasi = Lokasi::all();

        return view('aset.edit', compact('aset', 'kategori', 'lokasi'));
    }

    // Memperbarui data aset
    public function update(Request $request, Aset $aset)
    {
        $validated = $request->validate([
            'kode_aset' => 'required|string|max:50|unique:aset,kode_aset,' . $aset->id,
            'nama_aset' => 'required|string|max:150',
            'kategori_aset_id' => 'required|exists:kategori_aset,id',
            'lokasi_id' => 'nullable|exists:lokasi,id',
            'merk' => 'nullable|string|max:100',
            'deskripsi' => 'nullable|string',
            'kondisi' => 'required|in:baik,rusak,perlu_perawatan',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $updated = DB::transaction(function () use (
            $request,
            $aset,
            &$validated
        ) {
            $aset = Aset::whereKey($aset->id)->lockForUpdate()->firstOrFail();
            $sedangDipinjam = $aset->peminjaman()
                ->whereIn('status', ['disetujui', 'dipinjam'])
                ->exists();

            if ($sedangDipinjam && $validated['kondisi'] !== $aset->kondisi) {
                return false;
            }

            $kondisiLama = $aset->kondisi;
            $kondisiBaru = $validated['kondisi'];
            $validated['status'] = $sedangDipinjam
                ? 'dipinjam'
                : Aset::statusFromCondition($kondisiBaru);

            if ($request->hasFile('foto')) {
                if ($aset->foto_path) {
                    Storage::disk('public')->delete($aset->foto_path);
                }

                $validated['foto_path'] = $request->file('foto')
                    ->store('foto-aset', 'public');
            }

            unset($validated['foto']);

            $aset->update($validated);

            // Mencatat perubahan kondisi ke riwayat perawatan
            if ($kondisiLama !== $kondisiBaru) {
                Perawatan::create([
                    'aset_id' => $aset->id,
                    'user_id' => auth()->id(),
                    'jenis' => 'perubahan_kondisi',
                    'kondisi_sebelum' => $kondisiLama,
                    'kondisi_sesudah' => $kondisiBaru,
                    'tanggal' => now()->toDateString(),
                    'deskripsi' => 'Perubahan kondisi aset melalui pengelolaan inventaris.',
                    'biaya' => 0,
                ]);
            }

            return true;
        });

        if (! $updated) {
            return back()->withInput()->with(
                'error',
                'Kondisi aset tidak dapat diubah selama peminjaman masih aktif.'
            );
        }

        return redirect()->route('aset.index')
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    // Menghapus aset
    public function destroy(Aset $aset)
    {
        if ($aset->peminjaman()->exists() || $aset->perawatan()->exists()) {
            return back()->with(
                'error',
                'Aset tidak dapat dihapus karena memiliki riwayat peminjaman atau perawatan.'
            );
        }

        if ($aset->foto_path) {
            Storage::disk('public')->delete($aset->foto_path);
        }

        $aset->delete();

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil dihapus.');
    }
}
