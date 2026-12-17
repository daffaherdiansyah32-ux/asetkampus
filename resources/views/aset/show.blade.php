@extends('layouts.app')

@section('title', 'Detail Aset')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm text-slate-500">{{ $aset->kode_aset }}</p>
            <h1 class="text-2xl font-bold text-slate-900">{{ $aset->nama_aset }}</h1>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('aset.edit', $aset) }}" class="btn btn-warning">Edit Aset</a>
        @endif
    </div>

    <section class="card">
        <div class="card-body grid grid-cols-1 gap-6 md:grid-cols-[220px_1fr]">
            <div>
                @if ($aset->foto_path)
                    <img src="{{ asset('storage/'.$aset->foto_path) }}" alt="Foto {{ $aset->nama_aset }}"
                         class="aspect-square w-full rounded-xl object-cover">
                @else
                    <div class="flex aspect-square items-center justify-center rounded-xl bg-slate-100 text-sm text-slate-500">
                        Foto belum tersedia
                    </div>
                @endif
            </div>

            <dl class="grid grid-cols-1 gap-x-6 gap-y-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-slate-500">Kategori</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $aset->kategori?->nama ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Lokasi</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $aset->lokasi?->nama_lokasi ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Merk</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ $aset->merk ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Kondisi</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ ucfirst(str_replace('_', ' ', $aset->kondisi)) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Status</dt>
                    <dd class="mt-1 font-medium text-slate-900">{{ ucfirst($aset->status) }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-slate-500">Deskripsi</dt>
                    <dd class="mt-1 whitespace-pre-line text-slate-900">{{ $aset->deskripsi ?: '-' }}</dd>
                </div>
            </dl>
        </div>
    </section>

    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('aset.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        @if (auth()->user()->isPeminjam() && $aset->status === 'tersedia' && $aset->kondisi === 'baik')
            <a href="{{ route('peminjaman.create', ['aset_id' => $aset->id]) }}" class="btn btn-primary">Ajukan Peminjaman</a>
        @endif
    </div>
@endsection
