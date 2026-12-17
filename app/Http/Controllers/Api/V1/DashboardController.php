<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AsetResource;
use App\Models\Aset;
use App\Models\Peminjaman;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $pengajuanMenunggu = Peminjaman::where('status', 'menunggu');

        if (! $request->user()->isAdmin()) {
            $pengajuanMenunggu->where('peminjam_id', $request->user()->id);
        }

        $asetTerbaru = Aset::with(['kategori', 'lokasi'])
            ->latest()
            ->limit(5)
            ->get();

        return ApiResponse::success('Ringkasan dashboard berhasil ditampilkan.', [
            'statistik' => [
                'jumlah_aset' => Aset::count(),
                'aset_tersedia' => Aset::where('status', 'tersedia')->count(),
                'aset_dipinjam' => Aset::where('status', 'dipinjam')->count(),
                'pengajuan_menunggu' => $pengajuanMenunggu->count(),
            ],
            'aset_terbaru' => AsetResource::collection($asetTerbaru)->resolve($request),
        ]);
    }
}
