<?php

namespace App\Http\Controllers;

use App\Models\Aset;
use App\Models\Peminjaman;
use App\Models\Perawatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $user = auth()->user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $query = Peminjaman::with(['aset', 'peminjam', 'admin'])
            ->latest();

        if (!$user->isAdmin()) {
            $query->where('peminjam_id', $user->id);
        }

        $peminjaman = $query->paginate(10);

        return view('peminjaman.index', compact('peminjaman'));
    }

    // Form pengajuan peminjaman
    public function create()
    {
        if (!auth()->check()) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $aset = Aset::where('status', 'tersedia')
            ->where('kondisi', 'baik')
            ->get();

        return view('peminjaman.create', compact('aset'));
    }

    // Menyimpan pengajuan
    public function store(Request $request)
    {
        $user = auth()->user();

        if (!$user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'aset_id' => 'required|exists:aset,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'tanggal_rencana_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'tujuan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated, $user) {
            $aset = Aset::whereKey($validated['aset_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($aset->status !== 'tersedia' || $aset->kondisi !== 'baik') {
                abort(422, 'Aset tidak tersedia untuk dipinjam.');
            }

            $adaPengajuan = Peminjaman::where('aset_id', $aset->id)
                ->whereIn('status', ['menunggu', 'disetujui', 'dipinjam'])
                ->exists();

            if ($adaPengajuan) {
                abort(422, 'Aset sedang dalam proses peminjaman.');
            }

            Peminjaman::create([
                'aset_id' => $aset->id,
                'peminjam_id' => $user->id,
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                'tujuan' => $validated['tujuan'] ?? null,
                'status' => 'menunggu',
            ]);
        });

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
    public function setujui(Peminjaman $peminjaman)
    {
        $user = auth()->user();

        abort_unless($user && $user->isAdmin(), 403);

        DB::transaction(function () use ($peminjaman, $user) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            $aset = Aset::whereKey($peminjaman->aset_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'menunggu') {
                abort(422, 'Pengajuan ini sudah diproses.');
            }

            if ($aset->status !== 'tersedia' || $aset->kondisi !== 'baik') {
                abort(422, 'Aset tidak tersedia atau kondisinya tidak baik.');
            }

            $peminjaman->update([
                'status' => 'disetujui',
                'disetujui_oleh' => $user->id,
            ]);

            $aset->update([
                'status' => 'dipinjam',
            ]);
        });

        return back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    // Penolakan admin
    public function tolak(Request $request, Peminjaman $peminjaman)
    {
        $user = auth()->user();

        abort_unless($user && $user->isAdmin(), 403);

        $validated = $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ]);

        $ditolak = DB::transaction(function () use ($peminjaman, $validated, $user) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($peminjaman->status !== 'menunggu') {
                return false;
            }

            $peminjaman->update([
                'status' => 'ditolak',
                'disetujui_oleh' => $user->id,
                'catatan_admin' => $validated['catatan_admin'],
            ]);

            return true;
        });

        if (! $ditolak) {
            return back()->with('error', 'Pengajuan sudah diproses.');
        }

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    // Pengembalian aset
    public function kembalikan(Request $request, Peminjaman $peminjaman)
    {
        $user = auth()->user();

        abort_unless(
            $user && (
                $user->isAdmin() ||
                $peminjaman->peminjam_id === $user->id
            ),
            403
        );

        $validated = $request->validate([
            'kondisi' => 'required|in:baik,rusak,perlu_perawatan',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($peminjaman, $validated, $user) {
            $peminjaman = Peminjaman::whereKey($peminjaman->id)
                ->lockForUpdate()
                ->firstOrFail();

            $aset = Aset::whereKey($peminjaman->aset_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($peminjaman->status, ['disetujui', 'dipinjam'])) {
                abort(422, 'Peminjaman belum dapat dikembalikan.');
            }

            $kondisiLama = $aset->kondisi;
            $kondisiBaru = $validated['kondisi'];

            $peminjaman->update([
                'status' => 'dikembalikan',
                'tanggal_dikembalikan' => now()->toDateString(),
            ]);

            $aset->update([
                'kondisi' => $kondisiBaru,
                'status' => Aset::statusFromCondition($kondisiBaru),
            ]);

            Perawatan::create([
                'aset_id' => $aset->id,
                'user_id' => $user->id,
                'peminjaman_id' => $peminjaman->id,
                'jenis' => 'perubahan_kondisi',
                'kondisi_sebelum' => $kondisiLama,
                'kondisi_sesudah' => $kondisiBaru,
                'tanggal' => now()->toDateString(),
                'deskripsi' => $validated['deskripsi']
                    ?? 'Pemeriksaan kondisi setelah pengembalian.',
                'biaya' => 0,
            ]);
        });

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
