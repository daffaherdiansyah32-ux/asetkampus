@extends('layouts.app')

@section('title', 'Tambah Aset')

@section('content')

<h2 class="mb-4">Tambah Data Aset</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('aset.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Kode Aset</label>
                <input type="text" name="kode_aset" class="form-control"
                       value="{{ old('kode_aset') }}" required>
                @error('kode_aset') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Aset</label>
                <input type="text" name="nama_aset" class="form-control"
                       value="{{ old('nama_aset') }}" required>
                @error('nama_aset') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_aset_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('kategori_aset_id') == $item->id)>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_aset_id') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Lokasi</label>
                <select name="lokasi_id" class="form-select">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($lokasi as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('lokasi_id') == $item->id)>
                            {{ $item->nama_lokasi }}
                        </option>
                    @endforeach
                </select>
                @error('lokasi_id') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Merk</label>
                <input type="text" name="merk" class="form-control"
                       value="{{ old('merk') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi</label>
                <select name="kondisi" class="form-select" required>
                    <option value="baik">Baik</option>
                    <option value="rusak">Rusak</option>
                    <option value="perlu_perawatan">Perlu Perawatan</option>
                </select>
                <p class="mt-1 text-sm text-slate-500">Status ketersediaan ditentukan otomatis dari kondisi aset.</p>
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Aset</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                @error('foto') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('aset.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
