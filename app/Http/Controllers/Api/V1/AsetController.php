<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApiAssetIndexRequest;
use App\Http\Requests\AsetFormRequest;
use App\Http\Resources\AsetResource;
use App\Models\Aset;
use App\Models\KategoriAset;
use App\Models\Lokasi;
use App\Services\AsetService;
use App\Support\ApiResponse;
use Illuminate\Http\Request;

class AsetController extends Controller
{
    public function index(ApiAssetIndexRequest $request)
    {
        $validated = $request->validated();
        $search = trim($validated['search'] ?? '');

        $aset = Aset::with(['kategori', 'lokasi'])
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
            })
            ->latest()
            ->paginate($request->integer('per_page', 10))
            ->withQueryString();

        return ApiResponse::success('Data aset berhasil ditampilkan.', [
            'items' => AsetResource::collection($aset)->resolve($request),
            'pagination' => [
                'current_page' => $aset->currentPage(),
                'per_page' => $aset->perPage(),
                'last_page' => $aset->lastPage(),
                'total' => $aset->total(),
            ],
        ]);
    }

    public function show(Aset $aset)
    {
        $aset->load(['kategori', 'lokasi']);

        return ApiResponse::success(
            'Detail aset berhasil ditampilkan.',
            new AsetResource($aset)
        );
    }

    public function store(AsetFormRequest $request, AsetService $asetService)
    {
        $validated = $request->validated();
        $foto = $validated['foto'] ?? null;
        unset($validated['foto']);

        $aset = $asetService->store($validated, $foto);
        $aset->load(['kategori', 'lokasi']);

        return ApiResponse::success(
            'Aset berhasil ditambahkan.',
            new AsetResource($aset),
            201
        );
    }

    public function update(AsetFormRequest $request, Aset $aset, AsetService $asetService)
    {
        $validated = $request->validated();
        $foto = $validated['foto'] ?? null;
        unset($validated['foto']);

        if (! $asetService->update($aset, $validated, $foto)) {
            return ApiResponse::error(
                'Kondisi aset tidak dapat diubah selama peminjaman masih aktif.',
                422
            );
        }

        $aset->refresh()->load(['kategori', 'lokasi']);

        return ApiResponse::success(
            'Aset berhasil diperbarui.',
            new AsetResource($aset)
        );
    }

    public function destroy(Aset $aset, AsetService $asetService)
    {
        if (! $asetService->destroy($aset)) {
            return ApiResponse::error(
                'Aset tidak dapat dihapus karena memiliki riwayat peminjaman atau perawatan.',
                422
            );
        }

        return ApiResponse::success('Aset berhasil dihapus.', ['id' => $aset->id]);
    }
}
