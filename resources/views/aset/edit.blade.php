@extends('layouts.app')

@section('title', 'Edit Aset')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Edit Aset</h1>
        <p class="mt-1 text-sm text-slate-600">Perbarui informasi {{ $aset->nama_aset }}.</p>
    </div>

    <section class="card">
        <div class="card-body">
            <form action="{{ route('aset.update', $aset) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="kode_aset" class="form-label">Kode Aset</label>
                    <input id="kode_aset" name="kode_aset" type="text" maxlength="50"
                           value="{{ old('kode_aset', $aset->kode_aset) }}" class="form-control" required>
                    @error('kode_aset') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="nama_aset" class="form-label">Nama Aset</label>
                    <input id="nama_aset" name="nama_aset" type="text" maxlength="150"
                           value="{{ old('nama_aset', $aset->nama_aset) }}" class="form-control" required>
                    @error('nama_aset') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <label for="kategori_aset_id" class="form-label">Kategori</label>
                        <select id="kategori_aset_id" name="kategori_aset_id" class="form-select" required>
                            @foreach ($kategori as $item)
                                <option value="{{ $item->id }}" @selected(old('kategori_aset_id', $aset->kategori_aset_id) == $item->id)>
                                    {{ $item->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_aset_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="lokasi_id" class="form-label">Lokasi</label>
                        <select id="lokasi_id" name="lokasi_id" class="form-select">
                            <option value="">Pilih lokasi (opsional)</option>
                            @foreach ($lokasi as $item)
                                <option value="{{ $item->id }}" @selected(old('lokasi_id', $aset->lokasi_id) == $item->id)>
                                    {{ $item->nama_lokasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('lokasi_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="merk" class="form-label">Merk</label>
                    <input id="merk" name="merk" type="text" maxlength="100"
                           value="{{ old('merk', $aset->merk) }}" class="form-control">
                    @error('merk') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $aset->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="kondisi" class="form-label">Kondisi</label>
                    <select id="kondisi" name="kondisi" class="form-select" required>
                        @foreach (['baik' => 'Baik', 'rusak' => 'Rusak', 'perlu_perawatan' => 'Perlu perawatan'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('kondisi', $aset->kondisi) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-sm text-slate-500">Status ketersediaan ditentukan otomatis dari kondisi aset.</p>
                    @error('kondisi') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                @if ($aset->foto_path)
                    <div>
                        <p class="form-label">Foto saat ini</p>
                        <img src="{{ asset('storage/'.$aset->foto_path) }}" alt="Foto {{ $aset->nama_aset }}"
                             class="h-36 w-36 rounded-lg object-cover">
                    </div>
                @endif

                <div>
                    <label for="foto" class="form-label">Ganti Foto (JPG/PNG, maksimal 2 MB)</label>
                    <input id="foto" name="foto" type="file" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="form-control">
                    @error('foto') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('aset.show', $aset) }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection
