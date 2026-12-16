@extends('layouts.app')

@section('title', 'Data Lokasi')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Lokasi Aset</h2>
    <a href="{{ route('lokasi.create') }}" class="btn btn-primary">
        + Tambah Lokasi
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Lokasi</th>
                    <th>Nama Lokasi</th>
                    <th>Gedung</th>
                    <th>Ruangan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lokasi as $item)
                    <tr>
                        <td>{{ $lokasi->firstItem() + $loop->index }}</td>
                        <td>{{ $item->kode_lokasi }}</td>
                        <td>{{ $item->nama_lokasi }}</td>
                        <td>{{ $item->gedung ?? '-' }}</td>
                        <td>{{ $item->ruangan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('lokasi.edit', $item->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('lokasi.destroy', $item->id) }}"
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Hapus lokasi ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada data lokasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $lokasi->links() }}
    </div>
</div>

@endsection
