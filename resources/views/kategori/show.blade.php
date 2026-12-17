@extends('layouts.app')

@section('title', 'Detail Kategori')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">Kategori aset</p>
            <h1 class="text-2xl font-bold text-slate-900">{{ $kategori->nama }}</h1>
            <p class="mt-1 text-sm text-slate-600">{{ $kategori->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
        </div>
        <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-warning">Edit Kategori</a>
    </div>

    <section class="card">
        <div class="card-body">
            <h2 class="mb-4 text-lg font-semibold text-slate-900">Aset dalam kategori ini</h2>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama Aset</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aset as $item)
                            <tr>
                                <td>{{ $item->kode_aset }}</td>
                                <td>{{ $item->nama_aset }}</td>
                                <td>{{ $item->lokasi?->nama_lokasi ?? '-' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}</td>
                                <td>{{ ucfirst($item->status) }}</td>
                                <td><a href="{{ route('aset.show', $item) }}" class="btn btn-info btn-sm">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-500">Belum ada aset pada kategori ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $aset->links() }}</div>
        </div>
    </section>

    <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-4">Kembali ke Kategori</a>
@endsection
