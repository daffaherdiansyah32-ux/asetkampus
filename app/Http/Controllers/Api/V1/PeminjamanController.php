<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiApprovalRequest;
use App\Http\Requests\ReturnPeminjamanRequest;
use App\Http\Requests\StorePeminjamanRequest;
use App\Http\Resources\PeminjamanResource;
use App\Models\Peminjaman;
use App\Services\PeminjamanService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['aset', 'peminjam', 'admin'])->latest();

        if (! $request->user()->isAdmin()) {
            $query->where('peminjam_id', $request->user()->id);
        }

        $peminjaman = $query->paginate(10)->withQueryString();

        return ApiResponse::success('Data peminjaman berhasil ditampilkan.', [
            'items' => PeminjamanResource::collection($peminjaman)->resolve($request),
            'pagination' => [
                'current_page' => $peminjaman->currentPage(),
                'per_page' => $peminjaman->perPage(),
                'last_page' => $peminjaman->lastPage(),
                'total' => $peminjaman->total(),
            ],
        ]);
    }

    public function store(StorePeminjamanRequest $request, PeminjamanService $peminjamanService)
    {
        $peminjaman = $peminjamanService->store(
            $request->user(),
            $request->validated()
        );
        $peminjaman->load(['aset', 'peminjam', 'admin']);

        return ApiResponse::success(
            'Pengajuan peminjaman berhasil dibuat dan menunggu persetujuan admin.',
            new PeminjamanResource($peminjaman),
            201
        );
    }

    public function persetujuan(
        ApiApprovalRequest $request,
        Peminjaman $peminjaman,
        PeminjamanService $peminjamanService
    ) {
        $validated = $request->validated();

        if ($validated['status'] === 'disetujui') {
            $peminjaman = $peminjamanService->approve($peminjaman, $request->user());
        } else {
            $rejected = $peminjamanService->reject(
                $peminjaman,
                $request->user(),
                $validated['catatan_admin']
            );

            if (! $rejected) {
                return ApiResponse::error('Pengajuan ini sudah diproses.', 422);
            }

            $peminjaman = $peminjaman->fresh(['aset', 'peminjam', 'admin']);
        }

        return ApiResponse::success(
            'Status pengajuan berhasil diperbarui.',
            new PeminjamanResource($peminjaman)
        );
    }

    public function pengembalian(
        ReturnPeminjamanRequest $request,
        Peminjaman $peminjaman,
        PeminjamanService $peminjamanService
    ) {
        $peminjaman = $peminjamanService->processReturn(
            $peminjaman,
            $request->user(),
            $request->validated()
        );

        return ApiResponse::success(
            'Pengembalian aset berhasil dicatat.',
            new PeminjamanResource($peminjaman)
        );
    }
}
