@extends('layouts.app')

@section('title', 'Detail Perawatan')

@section('content')

<h2 class="mb-4">Detail Perawatan Aset</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th>Nama Aset</th>
                <td>{{ $perawatan->aset->nama_aset }}</td>
            </tr>
            <tr>
                <th>Kode Aset</th>
                <td>{{ $perawatan->aset->kode_aset }}</td>
            </tr>
            <tr>
                <th>Jenis Perawatan</th>
                <td>{{ ucfirst(str_replace('_', ' ', $perawatan->jenis)) }}</td>
            </tr>
            <tr>
                <th>Kondisi Sebelum</th>
                <td>{{ $perawatan->kondisi_sebelum ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kondisi Sesudah</th>
                <td>{{ $perawatan->kondisi_sesudah ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tanggal</th>
                <td>{{ $perawatan->tanggal }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $perawatan->deskripsi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Biaya</th>
                <td>Rp {{ number_format($perawatan->biaya, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Petugas</th>
                <td>{{ $perawatan->petugas->name ?? '-' }}</td>
            </tr>
        </table>

        <a href="{{ route('perawatan.index') }}" class="btn btn-secondary">
            Kembali
        </a>

        <a href="{{ route('perawatan.edit', $perawatan->id) }}"
           class="btn btn-warning">Edit</a>

    </div>
</div>

@endsection
