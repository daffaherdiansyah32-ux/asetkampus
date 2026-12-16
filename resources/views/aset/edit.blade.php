@extends('layouts.app')

@section('title', 'Edit Aset')

@section('content')

<h2 class="mb-4">Edit Data Aset</h2>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('aset.update', $aset->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Kode Aset</label>
                <input type="text" name="kode_aset" class="form-control"
                       value="{{ old('kode_aset', $aset->kode_aset) }}" required>
                @error('kode_aset') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label>Nama Aset</label>
                <input type="text" name="nama_aset" class="form-control"
                       value="{{ old('nama_aset', $aset->nama_aset) }}" required>
                @error('nama_aset') <div class="text-danger">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label>Kategori</label>
                <select name="kategori_aset_id" class="form-select" required>
                    @foreach($kategori as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('kategori_aset_id', $aset->kategori_aset_id) == $item->id)>
                            {{ $item->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Lokasi</label>
                <select name="lokasi_id" class="form-select">
                    <option value="">-- Pilih Lokasi --</option>
                    @foreach($lokasi as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('lokasi_id', $aset->lokasi_id) == $item->id)>
                            {{ $item->nama_lokasi }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Merk</label>
                <input type="text" name="merk" class="form-control"
                       value="{{ old('merk', $aset->merk) }}">
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $aset->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
                <label>Kondisi</label>
                <select name="kondisi" class="form-select">
                    @foreach(['baik' => 'Baik', 'rusak' => 'Rusak', 'perlu_perawatan' => 'Perlu Perawatan'] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('kondisi', $aset->kondisi) == $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-1 text-sm text-slate-500">Status ketersediaan ditentukan otomatis dari kondisi aset.</p>
            </div>

            <div class="mb-3">
                <label>Foto Aset Baru (Opsional)</label>
                <input type="file" name="foto" class="form-control" accept="image/*">
                @if($aset->foto_path)
                    <p class="mt-2">Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $aset->foto_path) }}"
                         width="120" alt="Foto aset">
                @endif
            </div>

            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('aset.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection
