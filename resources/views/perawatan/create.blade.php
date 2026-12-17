@extends('layouts.app')

@section('title', 'Tambah Perawatan')

@section('content')

<h2 class="mb-4">Tambah Riwayat Perawatan</h2>

<div class="card shadow-sm">
    <div class="card-body">

        @if($aset->isEmpty())
            <p role="status" class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800">
                Tidak ada aset yang dapat dipilih untuk perawatan saat ini.
            </p>
        @endif

        <form action="{{ route('perawatan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Aset</label>
                <select name="aset_id" class="form-select" required>
                    <option value="">-- Pilih Aset --</option>
                    @foreach($aset as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('aset_id') == $item->id)>
                            {{ $item->kode_aset }} - {{ $item->nama_aset }}
                        </option>
                    @endforeach
                </select>
                @error('aset_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Perawatan</label>
                <select name="jenis" class="form-select" required>
                    <option value="pemeriksaan" @selected(old('jenis', 'pemeriksaan') === 'pemeriksaan')>Pemeriksaan</option>
                    <option value="perbaikan" @selected(old('jenis') === 'perbaikan')>Perbaikan</option>
                    <option value="perubahan_kondisi" @selected(old('jenis') === 'perubahan_kondisi')>Perubahan Kondisi</option>
                </select>
                @error('jenis')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kondisi Setelah Perawatan</label>
                <select name="kondisi_sesudah" class="form-select" required>
                    <option value="baik" @selected(old('kondisi_sesudah', 'baik') === 'baik')>Baik</option>
                    <option value="rusak" @selected(old('kondisi_sesudah') === 'rusak')>Rusak</option>
                    <option value="perlu_perawatan" @selected(old('kondisi_sesudah') === 'perlu_perawatan')>Perlu Perawatan</option>
                </select>
                @error('kondisi_sesudah')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Perawatan</label>
                <input type="date" name="tanggal" class="form-control"
                       value="{{ old('tanggal', date('Y-m-d')) }}" required>
                @error('tanggal')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          rows="3">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Biaya Perawatan</label>
                <input type="number" name="biaya" class="form-control"
                       min="0" step="0.01" value="{{ old('biaya', 0) }}" required>
                @error('biaya')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" @disabled($aset->isEmpty())>Simpan</button>
            <a href="{{ route('perawatan.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection
