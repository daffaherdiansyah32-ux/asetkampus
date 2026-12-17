@extends('layouts.app')

@section('title', 'Kategori Aset')

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Kategori Aset</h1>
            <p class="mt-1 text-sm text-slate-600">Kelola kategori untuk mengelompokkan inventaris.</p>
        </div>
        <a href="{{ route('kategori.create') }}" class="btn btn-primary shrink-0">Tambah Kategori</a>
    </div>

    <section class="card">
        <div class="card-body">
            <form method="GET" action="{{ route('kategori.index') }}" class="mb-5 flex flex-col gap-2 sm:flex-row">
                <label for="search" class="sr-only">Cari kategori</label>
                <input id="search" type="search" name="search" value="{{ $search }}"
                       class="form-control" placeholder="Cari nama atau deskripsi kategori...">
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($kategori as $item)
                            <tr>
                                <td>{{ $kategori->firstItem() + $loop->index }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->deskripsi ?: '-' }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-1">
                                        <a href="{{ route('kategori.show', $item) }}" class="btn btn-info btn-sm">Detail</a>
                                        <a href="{{ route('kategori.edit', $item) }}" class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('kategori.destroy', $item) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin ingin menghapus kategori ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-500">
                                    {{ $search !== '' ? 'Kategori tidak ditemukan.' : 'Belum ada kategori.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $kategori->links() }}</div>
        </div>
    </section>
@endsection
