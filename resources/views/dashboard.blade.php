<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard AsetKampus
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h3 class="text-xl font-bold">
                    Selamat Datang, {{ Auth::user()->name }}
                </h3>

                <p class="text-gray-600 mt-2">
                    Role:
                    <span class="font-semibold">
                        {{ Auth::user()->role }}
                    </span>
                </p>
            </div>

            @if(Auth::user()->role === 'Admin')

                <h3 class="text-lg font-bold mb-4">Menu Administrator</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <a href="{{ route('aset.index') }}"
                       class="bg-blue-600 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Data Aset</h4>
                        <p>Kelola inventaris kampus.</p>
                    </a>

                    <a href="{{ route('kategori.index') }}"
                       class="bg-green-600 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Kategori Aset</h4>
                        <p>Kelola kategori aset.</p>
                    </a>

                    <a href="{{ route('lokasi.index') }}"
                       class="bg-purple-600 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Lokasi</h4>
                        <p>Kelola lokasi aset.</p>
                    </a>

                    <a href="{{ route('peminjaman.index') }}"
                       class="bg-orange-500 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Peminjaman</h4>
                        <p>Kelola pengajuan peminjaman.</p>
                    </a>

                    <a href="{{ route('perawatan.index') }}"
                       class="bg-red-600 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Perawatan</h4>
                        <p>Kelola perawatan aset.</p>
                    </a>

                </div>

            @else

                <h3 class="text-lg font-bold mb-4">Menu Peminjam</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <a href="{{ route('aset.index') }}"
                       class="bg-blue-600 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Daftar Aset</h4>
                        <p>Lihat aset dan detail kondisinya.</p>
                    </a>

                    <a href="{{ route('peminjaman.create') }}"
                       class="bg-green-600 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Ajukan Peminjaman</h4>
                        <p>Buat pengajuan peminjaman aset.</p>
                    </a>

                    <a href="{{ route('peminjaman.index') }}"
                       class="bg-purple-600 text-white p-6 rounded-lg">
                        <h4 class="font-bold text-lg">Riwayat Peminjaman</h4>
                        <p>Lihat status pengajuan peminjaman.</p>
                    </a>

                </div>

            @endif

        </div>
    </div>
</x-app-layout>
