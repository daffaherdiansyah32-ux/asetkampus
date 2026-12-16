@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')

<h2 class="mb-4">Tambah Lokasi Aset</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('lokasi.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Kode Lokasi</label>
                <input type="text" name="kode_lokasi" class="form-control"
                       value="{{ old('kode_lokasi') }}" required>
                @error('kode_lokasi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Nama Lokasi</label>
                <input type="text" name="nama_lokasi" class="form-control"
                       value="{{ old('nama_lokasi') }}" required>
                @error('nama_lokasi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Gedung</label>
                <input type="text" name="gedung" class="form-control">
            </div>

            <div class="mb-3">
                <label>Ruangan</label>
                <input type="text" name="ruangan" class="form-control">
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
