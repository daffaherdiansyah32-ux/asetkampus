@extends('layouts.app')

@section('title', 'Dashboard AsetKampus')

@section('content')
    <section class="mb-8 rounded-2xl bg-gradient-to-r from-indigo-700 to-indigo-500 p-6 text-white shadow-sm sm:p-8">
        <p class="text-sm font-medium text-indigo-100">Dashboard {{ auth()->user()->role }}</p>
        <h1 class="mt-2 text-2xl font-bold sm:text-3xl">
            Selamat datang, {{ auth()->user()->name }}
        </h1>
        <p class="mt-2 max-w-2xl text-sm text-indigo-100 sm:text-base">
            Kelola dan pantau peminjaman aset kampus melalui menu yang tersedia.
        </p>
    </section>

    <section aria-labelledby="dashboard-summary-title" class="mb-8">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 id="dashboard-summary-title" class="text-xl font-semibold text-slate-900">Ringkasan inventaris</h2>
                <p class="mt-1 text-sm text-slate-600">Data diperbarui langsung dari API AsetKampus.</p>
            </div>
        </div>

        <p id="dashboard-loading" role="status" class="rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-3 text-indigo-800">
            Memuat data dashboard...
        </p>
        <p id="dashboard-error" role="alert" class="hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-800"></p>

        <div id="dashboard-data" class="mt-4 hidden">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Jumlah aset</p>
                    <p id="stat-jumlah-aset" class="mt-2 text-3xl font-bold text-slate-900">0</p>
                </article>
                <article class="rounded-xl border border-emerald-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Aset tersedia</p>
                    <p id="stat-aset-tersedia" class="mt-2 text-3xl font-bold text-emerald-700">0</p>
                </article>
                <article class="rounded-xl border border-amber-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Aset dipinjam</p>
                    <p id="stat-aset-dipinjam" class="mt-2 text-3xl font-bold text-amber-700">0</p>
                </article>
                <article class="rounded-xl border border-indigo-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Pengajuan menunggu</p>
                    <p id="stat-pengajuan-menunggu" class="mt-2 text-3xl font-bold text-indigo-700">0</p>
                </article>
            </div>

            <section class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-lg font-semibold text-slate-900">Aset terbaru</h3>
                <p id="dashboard-assets-empty" class="mt-3 hidden text-sm text-slate-500">
                    Belum ada data aset untuk ditampilkan.
                </p>
                <ul id="dashboard-latest-assets" class="mt-3 divide-y divide-slate-100"></ul>
            </section>
        </div>
    </section>

    @if (auth()->user()->isAdmin())
        <h2 class="mb-4 text-xl font-semibold text-slate-900">Menu administrator</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('aset.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Data aset</h3>
                <p class="mt-2 text-sm text-slate-600">Kelola inventaris dan kondisi aset kampus.</p>
            </a>
            <a href="{{ route('kategori.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Kategori aset</h3>
                <p class="mt-2 text-sm text-slate-600">Atur kelompok dan jenis aset.</p>
            </a>
            <a href="{{ route('lokasi.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Lokasi</h3>
                <p class="mt-2 text-sm text-slate-600">Kelola lokasi penyimpanan aset.</p>
            </a>
            <a href="{{ route('peminjaman.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Peminjaman</h3>
                <p class="mt-2 text-sm text-slate-600">Tinjau dan proses pengajuan peminjaman.</p>
            </a>
            <a href="{{ route('perawatan.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Perawatan</h3>
                <p class="mt-2 text-sm text-slate-600">Lihat riwayat pemeriksaan dan perubahan kondisi.</p>
            </a>
        </div>
    @else
        <h2 class="mb-4 text-xl font-semibold text-slate-900">Menu peminjam</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('aset.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Daftar aset</h3>
                <p class="mt-2 text-sm text-slate-600">Cari aset yang tersedia dan lihat detailnya.</p>
            </a>
            <a href="{{ route('peminjaman.create') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Ajukan peminjaman</h3>
                <p class="mt-2 text-sm text-slate-600">Kirim pengajuan untuk mendapatkan persetujuan admin.</p>
            </a>
            <a href="{{ route('peminjaman.index') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <h3 class="font-semibold text-indigo-700">Riwayat peminjaman</h3>
                <p class="mt-2 text-sm text-slate-600">Pantau status pengajuan milik Anda.</p>
            </a>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', async () => {
            const loading = document.getElementById('dashboard-loading');
            const error = document.getElementById('dashboard-error');
            const dashboard = document.getElementById('dashboard-data');

            try {
                const response = await fetch(@json(route('api.v1.dashboard')), {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });
                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Data dashboard gagal dimuat.');
                }

                const { statistik, aset_terbaru: asetTerbaru } = result.data;
                document.getElementById('stat-jumlah-aset').textContent = statistik.jumlah_aset;
                document.getElementById('stat-aset-tersedia').textContent = statistik.aset_tersedia;
                document.getElementById('stat-aset-dipinjam').textContent = statistik.aset_dipinjam;
                document.getElementById('stat-pengajuan-menunggu').textContent = statistik.pengajuan_menunggu;

                const list = document.getElementById('dashboard-latest-assets');
                const empty = document.getElementById('dashboard-assets-empty');

                if (asetTerbaru.length === 0) {
                    empty.classList.remove('hidden');
                } else {
                    asetTerbaru.forEach((aset) => {
                        const item = document.createElement('li');
                        item.className = 'flex flex-col gap-1 py-3 sm:flex-row sm:items-center sm:justify-between';

                        const name = document.createElement('a');
                        name.href = `/aset/${encodeURIComponent(aset.id)}`;
                        name.className = 'font-medium text-indigo-700 hover:text-indigo-900';
                        name.textContent = `${aset.nama_aset} (${aset.kode_aset})`;

                        const status = document.createElement('span');
                        status.className = 'text-sm text-slate-500';
                        status.textContent = `${aset.kondisi.replace(/_/g, ' ')} · ${aset.status}`;

                        item.append(name, status);
                        list.append(item);
                    });
                }

                dashboard.classList.remove('hidden');
            } catch (exception) {
                error.textContent = exception instanceof Error
                    ? exception.message
                    : 'Terjadi kesalahan saat memuat dashboard.';
                error.classList.remove('hidden');
            } finally {
                loading.classList.add('hidden');
            }
        });
    </script>
@endsection
