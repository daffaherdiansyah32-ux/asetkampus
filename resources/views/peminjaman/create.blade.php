@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')

<h2 class="mb-4">Form Pengajuan Peminjaman</h2>

<div class="card shadow-sm">
    <div class="card-body">

        @if($aset->isEmpty())
            <p role="status" class="mb-4 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-amber-800">
                Belum ada aset yang tersedia dan layak dipinjam.
            </p>
        @endif

        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Pilih Aset</label>
                <select name="aset_id" class="form-select" required>
                    <option value="">-- Pilih Aset --</option>
                    @foreach($aset as $item)
                        <option value="{{ $item->id }}"
                            @selected(old('aset_id', request('aset_id')) == $item->id)>
                            {{ $item->kode_aset }} - {{ $item->nama_aset }}
                        </option>
                    @endforeach
                </select>
                @error('aset_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tanggal Pinjam</label>
                <input type="date" name="tanggal_pinjam"
                       class="form-control"
                       value="{{ old('tanggal_pinjam') }}" required>
                @error('tanggal_pinjam')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Rencana Tanggal Kembali</label>
                <input type="date" name="tanggal_rencana_kembali"
                       class="form-control"
                       value="{{ old('tanggal_rencana_kembali') }}" required>
                @error('tanggal_rencana_kembali')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tujuan Peminjaman</label>
                <textarea name="tujuan" class="form-control"
                          rows="3">{{ old('tujuan') }}</textarea>
                @error('tujuan')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary" @disabled($aset->isEmpty())>
                Ajukan Peminjaman
            </button>

            <a href="{{ route('peminjaman.index') }}"
               class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

@endsection
