<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f172a">
    <title>Aset Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100 antialiased">
    <header class="border-b border-white/10">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight">
                Aset<span class="text-cyan-400">Kampus</span>
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">
                        Buka dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-200 hover:bg-white/10">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-cyan-400 px-4 py-2 text-sm font-semibold text-slate-950 hover:bg-cyan-300">
                        Daftar
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="mx-auto grid max-w-7xl gap-12 px-6 py-24 md:grid-cols-2 md:items-center md:py-32">
            <div>
                <p class="mb-5 text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">
                    Sistem inventaris kampus
                </p>
                <h1 class="max-w-2xl text-4xl font-bold leading-tight tracking-tight sm:text-5xl">
                    Kelola aset dan peminjaman dengan lebih tertata.
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">
                    Catat inventaris, pantau lokasi dan kondisi aset, serta kelola pengajuan peminjaman dan riwayat perawatan dalam satu aplikasi.
                </p>
                <div class="mt-9 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-cyan-400 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-300">
                            Lanjutkan ke dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-cyan-400 px-5 py-3 font-semibold text-slate-950 hover:bg-cyan-300">
                            Masuk ke aplikasi
                        </a>
                        <a href="{{ route('register') }}" class="rounded-lg border border-white/20 px-5 py-3 font-semibold text-white hover:bg-white/10">
                            Buat akun peminjam
                        </a>
                    @endauth
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-white/[0.04] p-8 shadow-2xl shadow-cyan-950/30">
                <h2 class="text-xl font-semibold">Satu alur untuk aset kampus</h2>
                <ul class="mt-6 space-y-5 text-slate-300">
                    <li class="flex gap-4">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-cyan-400"></span>
                        <span><strong class="text-white">Inventaris:</strong> kelompokkan aset berdasarkan kategori, lokasi, dan kondisi.</span>
                    </li>
                    <li class="flex gap-4">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-cyan-400"></span>
                        <span><strong class="text-white">Peminjaman:</strong> ajukan, setujui, dan catat pengembalian aset.</span>
                    </li>
                    <li class="flex gap-4">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-cyan-400"></span>
                        <span><strong class="text-white">Perawatan:</strong> simpan perubahan kondisi dan riwayat penanganan.</span>
                    </li>
                </ul>
            </div>
        </section>
    </main>

    <footer class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-6 py-6 text-sm text-slate-400">
            AsetKampus &mdash; Inventaris dan peminjaman aset.
        </div>
    </footer>
</body>
</html>
