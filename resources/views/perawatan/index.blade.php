@extends('layouts.app')

@section('title', 'Data Perawatan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Riwayat Perawatan Aset</h2>
    <a href="{{ route('perawatan.create') }}" class="btn btn-primary">
        + Tambah Perawatan
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Aset</th>
                        <th>Jenis Perawatan</th>
                        <th>Kondisi Sebelum</th>
                        <th>Kondisi Sesudah</th>
                        <th>Tanggal</th>
                        <th>Biaya</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($perawatan as $item)
                        <tr>
                            <td>{{ $perawatan->firstItem() + $loop->index }}</td>
                            <td>{{ $item->aset->nama_aset }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->jenis)) }}</td>
                            <td>{{ $item->kondisi_sebelum ?? '-' }}</td>
                            <td>{{ $item->kondisi_sesudah ?? '-' }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>Rp {{ number_format($item->biaya, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('perawatan.show', $item->id) }}"
                                   class="btn btn-info btn-sm">Detail</a>

                                <a href="{{ route('perawatan.edit', $item->id) }}"
                                   class="btn btn-warning btn-sm">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Belum ada riwayat perawatan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $perawatan->links() }}
    </div>
</div>

@endsection
