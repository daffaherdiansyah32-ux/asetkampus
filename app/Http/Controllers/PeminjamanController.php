<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReturnPeminjamanRequest;
use App\Http\Requests\StorePeminjamanRequest;
use App\Models\Aset;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $user = auth()->user();

        if (! $user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $query = Peminjaman::with(['aset', 'peminjam', 'admin'])
            ->latest();

        if (! $user->isAdmin()) {
            $query->where('peminjam_id', $user->id);
        }

        $peminjaman = $query->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    // Form pengajuan peminjaman
    public function create()
    {
        if (! auth()->check()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $aset = Aset::where('status', 'tersedia')
            ->where('kondisi', 'baik')
            ->get();

        return view('peminjaman.create', compact('aset'));
    }

    // Menyimpan pengajuan
    public function store(StorePeminjamanRequest $request, PeminjamanService $peminjamanService)
    {
        $user = auth()->user();

        if (! $user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validated();

        $peminjamanService->store($user, $validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    // Detail peminjaman
    public function show(Peminjaman $peminjaman)
    {
        $this->authorizePeminjaman($peminjaman);

        $peminjaman->load(['aset', 'peminjam', 'admin']);

        return view('peminjaman.show', compact('peminjaman'));
    }

    // Persetujuan admin
    public function setujui(Peminjaman $peminjaman, PeminjamanService $peminjamanService)
    {
        $user = auth()->user();

        abort_unless($user && $user->isAdmin(), 403);

        $peminjamanService->approve($peminjaman, $user);

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    // Penolakan admin
    public function tolak(Request $request, Peminjaman $peminjaman, PeminjamanService $peminjamanService)
    {
        $user = auth()->user();

        abort_unless($user && $user->isAdmin(), 403);

        $validated = $request->validate(
            ['catatan_admin' => ['required', 'string', 'max:1000']],
            [
                'catatan_admin.required' => 'Alasan penolakan wajib diisi.',
                'catatan_admin.max' => 'Alasan penolakan maksimal 1000 karakter.',
            ]
        );

        $ditolak = $peminjamanService->reject(
            $peminjaman,
            $user,
            $validated['catatan_admin']
        );

        if (! $ditolak) {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    // Pengembalian aset
    public function kembalikan(
        ReturnPeminjamanRequest $request,
        Peminjaman $peminjaman,
        PeminjamanService $peminjamanService
    )
    {
        $user = auth()->user();

        $validated = $request->validated();

        $peminjamanService->processReturn($peminjaman, $user, $validated);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Pengembalian aset berhasil dicatat.');
    }

    // Membatasi akses detail peminjaman
    private function authorizePeminjaman(Peminjaman $peminjaman): void
    {
        $user = auth()->user();

        abort_unless(
            $user && (
                $user->isAdmin() ||
                $peminjaman->peminjam_id === $user->id
            ),
            403
        );
    }
}
