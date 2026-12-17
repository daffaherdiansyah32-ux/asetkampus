<?php

namespace App\Http\Controllers;

use App\Http\Requests\KategoriAsetFormRequest;
use App\Models\KategoriAset;
use Illuminate\Http\Request;

class KategoriAsetController extends Controller
{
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

        $kategori = KategoriAset::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama', 'like', '%'.$search.'%')
                    ->orWhere('deskripsi', 'like', '%'.$search.'%');
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', compact('kategori', 'search'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(KategoriAsetFormRequest $request)
    {
        KategoriAset::create($request->validated());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(KategoriAset $kategori)
    {
        $aset = $kategori->aset()
            ->with('lokasi')
            ->latest()
            ->paginate(10);

        return view('kategori.show', compact('kategori', 'aset'));
    }

    public function edit(KategoriAset $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(KategoriAsetFormRequest $request, KategoriAset $kategori)
    {
        $kategori->update($request->validated());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriAset $kategori)
    {
        if ($kategori->aset()->exists()) {
            return back()->with('error', 'Kategori masih digunakan oleh aset.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
