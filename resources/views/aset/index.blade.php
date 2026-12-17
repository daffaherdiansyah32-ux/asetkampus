@extends('layouts.app')

@section('title', 'Data Aset')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Aset Kampus</h1>
            <p class="mt-1 text-sm text-slate-600">Cari aset berdasarkan nama, kode, kategori, merk, atau lokasi.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('aset.create') }}" class="btn btn-primary shrink-0">Tambah Aset</a>
        @endif
    </div>

    <section class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('aset.index') }}" class="mb-5 flex flex-col gap-2 sm:flex-row">
                <label for="search" class="sr-only">Cari aset</label>
                <input id="search" type="search" name="search" value="{{ $search }}"
                       class="form-control" placeholder="Cari nama, kode, kategori, merk, lokasi...">
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('aset.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Kode</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aset as $item)
                            <tr>
                                <td>{{ $aset->firstItem() + $loop->index }}</td>
                                <td>
                                    @if ($item->foto_path)
                                        <img src="{{ asset('storage/'.$item->foto_path) }}"
                                             alt="Foto {{ $item->nama_aset }}"
                                             class="h-14 w-14 rounded-lg object-cover"
                                             loading="lazy" decoding="async">
                                    @else
                                        <span class="text-slate-500">Belum ada foto</span>
                                    @endif
                                </td>
                                <td>{{ $item->kode_aset }}</td>
                                <td>{{ $item->nama_aset }}</td>
                                <td>{{ $item->kategori?->nama ?? '-' }}</td>
                                <td>{{ $item->lokasi?->nama_lokasi ?? '-' }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}</td>
                                <td>{{ ucfirst($item->status) }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-1">
                                        <a href="{{ route('aset.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                                        @if (auth()->user()->isAdmin())
                                            <a href="{{ route('aset.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('aset.destroy', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Yakin ingin menghapus aset ini?')">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8 text-center text-slate-500">
                                    {{ $search !== '' ? 'Aset tidak ditemukan.' : 'Belum ada data aset.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $aset->links() }}</div>
        </div>
    </section>
@endsection
