@extends('layouts.app')

@section('title', 'Edit Perawatan')

@section('content')

<h2 class="mb-4">Edit Data Perawatan</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <form action="{{ route('perawatan.update', $perawatan->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Aset</label>
                <input type="text" class="form-control"
                       value="{{ $perawatan->aset->nama_aset }}" disabled>
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Perawatan</label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ old('tanggal', $perawatan->tanggal) }}" required>
                @error('tanggal')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          rows="3">{{ old('deskripsi', $perawatan->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Biaya</label>
                <input type="number" name="biaya" class="form-control"
                       min="0" step="0.01"
                       value="{{ old('biaya', $perawatan->biaya) }}" required>
                @error('biaya')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('perawatan.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection
