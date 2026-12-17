@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

<h2 class="mb-4">Detail Peminjaman</h2>

<div class="card shadow-sm">
    <div class="card-body">

        <table class="table table-bordered">
            <tr>
                <th>Nama Aset</th>
                <td>{{ $peminjaman->aset->nama_aset }}</td>
            </tr>
            <tr>
                <th>Kode Aset</th>
                <td>{{ $peminjaman->aset->kode_aset }}</td>
            </tr>
            <tr>
                <th>Peminjam</th>
                <td>{{ $peminjaman->peminjam->name }}</td>
            </tr>
            <tr>
                <th>Tanggal Pinjam</th>
                <td>{{ $peminjaman->tanggal_pinjam }}</td>
            </tr>
            <tr>
                <th>Rencana Kembali</th>
                <td>{{ $peminjaman->tanggal_rencana_kembali }}</td>
            </tr>
            <tr>
                <th>Tanggal Dikembalikan</th>
                <td>{{ $peminjaman->tanggal_dikembalikan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Tujuan</th>
                <td>{{ $peminjaman->tujuan ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ ucfirst($peminjaman->status) }}</td>
            </tr>
            <tr>
                <th>Catatan Admin</th>
                <td>{{ $peminjaman->catatan_admin ?? '-' }}</td>
            </tr>
        </table>

        @if($peminjaman->status === 'menunggu' && auth()->user()->isAdmin())
            <form action="{{ route('peminjaman.setujui', $peminjaman->id) }}"
                  method="POST" class="d-inline">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-success">
                    Setujui
                </button>
            </form>

            <form action="{{ route('peminjaman.tolak', $peminjaman->id) }}"
                  method="POST" class="mt-3">
                @csrf
                @method('PATCH')

                <label class="form-label">Alasan Penolakan</label>
                <textarea name="catatan_admin" class="form-control mb-2"
                          required>{{ old('catatan_admin') }}</textarea>

                <button type="submit" class="btn btn-danger">
                    Tolak Peminjaman
                </button>
            </form>
        @endif

        @if(in_array($peminjaman->status, ['disetujui', 'dipinjam']))
            <hr>

            <form action="{{ route('peminjaman.kembalikan', $peminjaman->id) }}"
                  method="POST">
                @csrf
                @method('PATCH')

                <label class="form-label">Kondisi Aset Saat Dikembalikan</label>

                <select name="kondisi" class="form-select mb-3" required>
                    <option value="baik" @selected(old('kondisi', 'baik') === 'baik')>Baik</option>
                    <option value="rusak" @selected(old('kondisi') === 'rusak')>Rusak</option>
                    <option value="perlu_perawatan" @selected(old('kondisi') === 'perlu_perawatan')>Perlu Perawatan</option>
                </select>
                @error('kondisi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label for="deskripsi-pengembalian" class="form-label">Catatan Pengembalian</label>
                <textarea id="deskripsi-pengembalian" name="deskripsi" class="form-control mb-3"
                          rows="3">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn btn-primary">
                    Proses Pengembalian
                </button>
            </form>
        @endif

        <a href="{{ route('peminjaman.index') }}"
           class="btn btn-secondary mt-3">
            Kembali
        </a>

    </div>
</div>

@endsection
