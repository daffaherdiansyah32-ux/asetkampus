@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Peminjaman Aset</h2>
    @if (auth()->user()->isPeminjam())
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            + Ajukan Peminjaman
        </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Aset</th>
                        <th>Peminjam</th>
                        <th>Tanggal Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $item)
                        <tr>
                            <td>{{ $peminjaman->firstItem() + $loop->index }}</td>
                            <td>{{ $item->aset->nama_aset }}</td>
                            <td>{{ $item->peminjam->name }}</td>
                            <td>{{ $item->tanggal_pinjam }}</td>
                            <td>{{ $item->tanggal_rencana_kembali }}</td>
                            <td>
                                {{ ucfirst($item->status) }}
                            </td>
                            <td>
                                <a href="{{ route('peminjaman.show', $item->id) }}"
                                   class="btn btn-info btn-sm">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data peminjaman.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $peminjaman->links() }}
    </div>
</div>

@endsection
