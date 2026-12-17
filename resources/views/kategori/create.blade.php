@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Tambah Kategori</h1>
        <p class="mt-1 text-sm text-slate-600">Buat kategori baru untuk inventaris kampus.</p>
    </div>

    <section class="card">
        <div class="card-body">
            <form action="{{ route('kategori.store') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="nama" class="form-label">Nama Kategori</label>
                    <input id="nama" name="nama" type="text" maxlength="100"
                           value="{{ old('nama') }}" class="form-control" required>
                    @error('nama') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Kategori</button>
                    <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
