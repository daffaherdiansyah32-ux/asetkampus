<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Perawatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PerawatanController extends Controller
{
    // Menampilkan riwayat perawatan
    public function index()
    {
        $perawatan = Perawatan::with(['aset', 'petugas'])
            ->latest()
            ->paginate(10);

        return view('perawatan.index', compact('perawatan'));
    }

    // Form tambah perawatan
    public function create()
    {
        $aset = Aset::whereDoesntHave('peminjaman', function ($query) {
            $query->whereIn('status', ['disetujui', 'dipinjam']);
        })->get();

        return view('perawatan.create', compact('aset'));
    }

    // Menyimpan perawatan dan perubahan kondisi aset
    public function store(Request $request)
    {
        $validated = $request->validate(
            [
                'aset_id' => ['required', 'exists:aset,id'],
                'jenis' => ['required', 'in:pemeriksaan,perbaikan,perubahan_kondisi'],
                'kondisi_sesudah' => ['required', 'in:baik,rusak,perlu_perawatan'],
                'tanggal' => ['required', 'date'],
                'deskripsi' => ['nullable', 'string', 'max:2000'],
                'biaya' => ['required', 'numeric', 'min:0'],
            ],
            [
                'aset_id.required' => 'Aset wajib dipilih.',
                'aset_id.exists' => 'Aset yang dipilih tidak ditemukan.',
                'jenis.required' => 'Jenis perawatan wajib dipilih.',
                'jenis.in' => 'Jenis perawatan tidak valid.',
                'kondisi_sesudah.required' => 'Kondisi setelah perawatan wajib dipilih.',
                'kondisi_sesudah.in' => 'Kondisi setelah perawatan tidak valid.',
                'tanggal.required' => 'Tanggal perawatan wajib diisi.',
                'tanggal.date' => 'Tanggal perawatan tidak valid.',
                'deskripsi.max' => 'Deskripsi maksimal 2000 karakter.',
                'biaya.required' => 'Biaya perawatan wajib diisi.',
                'biaya.numeric' => 'Biaya perawatan harus berupa angka.',
                'biaya.min' => 'Biaya perawatan tidak boleh kurang dari nol.',
            ]
        );

        $recorded = DB::transaction(function () use ($validated) {
            $aset = Aset::whereKey($validated['aset_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $sedangDipinjam = $aset->peminjaman()
                ->whereIn('status', ['disetujui', 'dipinjam'])
                ->exists();

            if ($sedangDipinjam) {
                return false;
            }

            $kondisiLama = $aset->kondisi;
            $kondisiBaru = $validated['kondisi_sesudah'];

            Perawatan::create([
                'aset_id' => $aset->id,
                'user_id' => auth()->id(),
                'jenis' => $validated['jenis'],
                'kondisi_sebelum' => $kondisiLama,
                'kondisi_sesudah' => $kondisiBaru,
                'tanggal' => $validated['tanggal'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'biaya' => $validated['biaya'],
            ]);

            // Menyesuaikan status dan kondisi aset
            $aset->update([
                'kondisi' => $kondisiBaru,
                'status' => Aset::statusFromCondition($kondisiBaru),
            ]);

            return true;
        });

        if (! $recorded) {
            return back()->withInput()->with(
                'error',
                'Perawatan tidak dapat dicatat selama aset masih dipinjam.'
            );
        }

        return redirect()->route('perawatan.index')
            ->with('success', 'Riwayat perawatan berhasil ditambahkan.');
    }

    // Detail perawatan
    public function show(Perawatan $perawatan)
    {
        $perawatan->load(['aset', 'petugas']);

        return view('perawatan.show', compact('perawatan'));
    }

    // Form edit perawatan
    public function edit(Perawatan $perawatan)
    {
        $aset = Aset::all();

        return view('perawatan.edit', compact('perawatan', 'aset'));
    }

    // Memperbarui data perawatan
    public function update(Request $request, Perawatan $perawatan)
    {
        $validated = $request->validate(
            [
                'deskripsi' => ['nullable', 'string', 'max:2000'],
                'tanggal' => ['required', 'date'],
                'biaya' => ['required', 'numeric', 'min:0'],
            ],
            [
                'deskripsi.max' => 'Deskripsi maksimal 2000 karakter.',
                'tanggal.required' => 'Tanggal perawatan wajib diisi.',
                'tanggal.date' => 'Tanggal perawatan tidak valid.',
                'biaya.required' => 'Biaya perawatan wajib diisi.',
                'biaya.numeric' => 'Biaya perawatan harus berupa angka.',
                'biaya.min' => 'Biaya perawatan tidak boleh kurang dari nol.',
            ]
        );

        $perawatan->update($validated);

        return redirect()->route('perawatan.index')
            ->with('success', 'Data perawatan berhasil diperbarui.');
    }

    // Menghapus riwayat perawatan
    public function destroy(Perawatan $perawatan)
    {
        return back()->with(
            'error',
            'Riwayat perawatan tidak dapat dihapus agar histori kondisi aset tetap terjaga.'
        );
    }
}
