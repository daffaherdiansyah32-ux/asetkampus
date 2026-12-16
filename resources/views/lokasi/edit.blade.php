@extends('layouts.app')

@section('title', 'Edit Lokasi')

@section('content')

<h2 class="mb-4">Edit Lokasi Aset</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Lokasi</label>
                <input type="text" name="kode_lokasi" class="form-control"
                       value="{{ old('kode_lokasi', $lokasi->kode_lokasi) }}" required>
                @error('kode_lokasi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Nama Lokasi</label>
                <input type="text" name="nama_lokasi" class="form-control"
                       value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}" required>
                @error('nama_lokasi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label>Gedung</label>
                <input type="text" name="gedung" class="form-control"
                       value="{{ old('gedung', $lokasi->gedung) }}">
            </div>

            <div class="mb-3">
                <label>Ruangan</label>
                <input type="text" name="ruangan" class="form-control"
                       value="{{ old('ruangan', $lokasi->ruangan) }}">
            </div>

            <div class="mb-3">
                <label>Keterangan</label>
                <textarea name="keterangan" class="form-control">{{ old('keterangan', $lokasi->keterangan) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
