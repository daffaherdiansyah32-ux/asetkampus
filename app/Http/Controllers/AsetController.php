<?php

namespace App\Http\Controllers;

use App\Http\Requests\AsetFormRequest;
use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Services\AsetService;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    // Menampilkan seluruh aset
    public function index(Request $request)
    {
        $validated = $request->validate(
            ['search' => ['nullable', 'string', 'max:100']],
            [
                'search.string' => 'Kata pencarian harus berupa teks.',
                'search.max' => 'Kata pencarian maksimal 100 karakter.',
            ]
        );
        $search = trim($validated['search'] ?? '');

        $query = Aset::with(['kategori', 'lokasi'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('kode_aset', 'like', '%'.$search.'%')
                        ->orWhere('nama_aset', 'like', '%'.$search.'%')
                        ->orWhere('merk', 'like', '%'.$search.'%')
                        ->orWhereHas('kategori', function ($query) use ($search) {
                            $query->where('nama', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('lokasi', function ($query) use ($search) {
                            $query->where('nama_lokasi', 'like', '%'.$search.'%');
                        });
                });
            });

        $aset = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('aset.index', compact('aset', 'search'));
    }

    // Menampilkan form tambah aset
    public function create()
    {
        $kategori = KategoriAset::all();
        $lokasi = Lokasi::all();

        return view('aset.create', compact('kategori', 'lokasi'));
    }

    // Menyimpan aset baru
    public function store(AsetFormRequest $request, AsetService $asetService)
    {
        $validated = $request->validated();
        $foto = $validated['foto'] ?? null;
        unset($validated['foto']);

        $asetService->store($validated, $foto);

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil ditambahkan.');
    }

    // Menampilkan detail aset
    public function show(Aset $aset)
    {
        $aset->load(['kategori', 'lokasi']);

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
    public function update(AsetFormRequest $request, Aset $aset, AsetService $asetService)
    {
        $validated = $request->validated();
        $foto = $validated['foto'] ?? null;
        unset($validated['foto']);
        $updated = $asetService->update($aset, $validated, $foto);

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
    public function destroy(Aset $aset, AsetService $asetService)
    {
        if (! $asetService->destroy($aset)) {
            return back()->with(
                'error',
                'Aset tidak dapat dihapus karena memiliki riwayat peminjaman atau perawatan.'
            );
        }

        return redirect()->route('aset.index')
            ->with('success', 'Aset berhasil dihapus.');
    }
}
