@extends('layouts.app')

@section('title', 'Data Aset')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Data Aset Kampus</h2>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('aset.create') }}" class="btn btn-primary">
            + Tambah Aset
        </a>
    @endif
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Kode Aset</th>
                        <th>Nama Aset</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aset as $item)
                        <tr>
                            <td>{{ $aset->firstItem() + $loop->index }}</td>
                            <td>
                                @if($item->foto_path)
                                    <img src="{{ asset('storage/' . $item->foto_path) }}"
                                         alt="{{ $item->nama_aset }}"
                                         class="h-14 w-14 rounded-lg object-cover"
                                         loading="lazy"
                                         decoding="async">
                                @else
                                    <span class="text-slate-500">-</span>
                                @endif
                            </td>
                            <td>{{ $item->kode_aset }}</td>
                            <td>{{ $item->nama_aset }}</td>
                            <td>{{ $item->kategori->nama }}</td>
                            <td>{{ $item->lokasi->nama_lokasi ?? '-' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $item->kondisi)) }}</td>
                            <td>{{ ucfirst($item->status) }}</td>
                            <td>
                                <a href="{{ route('aset.show', $item->id) }}"
                                   class="btn btn-info btn-sm">Detail</a>

                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('aset.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">Edit</a>

                                    <form action="{{ route('aset.destroy', $item->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus aset ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada data aset.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $aset->links() }}
    </div>
</div>

@endsection
