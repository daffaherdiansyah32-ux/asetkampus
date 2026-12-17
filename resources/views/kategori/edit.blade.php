@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Edit Kategori</h1>
        <p class="mt-1 text-sm text-slate-600">Perbarui informasi kategori {{ $kategori->nama }}.</p>
    </div>

    <section class="card">
        <div class="card-body">
            <form action="{{ route('kategori.update', $kategori) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label for="nama" class="form-label">Nama Kategori</label>
                    <input id="nama" name="nama" type="text" maxlength="100"
                           value="{{ old('nama', $kategori->nama) }}" class="form-control" required>
                    @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('kategori.show', $kategori) }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
