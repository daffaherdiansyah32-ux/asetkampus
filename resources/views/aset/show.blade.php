@extends('layouts.app')

@section('title', 'Detail Aset')

@section('content')

<h2 class="mb-4">Detail Aset</h2>

<div class="card shadow-sm">
    <div class="card-body">

        @if($aset->foto_path)
            <img src="{{ asset('storage/' . $aset->foto_path) }}"
                 alt="Foto aset" class="img-thumbnail mb-3" width="200">
        @endif

        <table class="table table-bordered">
            <tr>
                <th>Kode Aset</th>
                <td>{{ $aset->kode_aset }}</td>
            </tr>
            <tr>
                <th>Nama Aset</th>
                <td>{{ $aset->nama_aset }}</td>
            </tr>
            <tr>
                <th>Kategori</th>
                <td>{{ $aset->kategori->nama }}</td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td>{{ $aset->lokasi->nama_lokasi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Merk</th>
                <td>{{ $aset->merk ?? '-' }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $aset->deskripsi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kondisi</th>
                <td>{{ ucfirst(str_replace('_', ' ', $aset->kondisi)) }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($aset->status) }}</td>
            </tr>
        </table>

        <a href="{{ route('aset.index') }}" class="btn btn-secondary">Kembali</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('aset.edit', $aset->id) }}" class="btn btn-warning">Edit</a>
        @endif

    </div>
</div>

@endsection
