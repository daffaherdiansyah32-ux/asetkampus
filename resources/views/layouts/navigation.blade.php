<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex min-h-16 items-center justify-between gap-4">
            <div class="flex items-center gap-8">
                <a href="{{ route('dashboard') }}" class="shrink-0 text-lg font-bold text-indigo-700">
                    AsetKampus
                </a>

                <div class="hidden items-center gap-1 md:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard', 'dashboard.admin', 'dashboard.peminjam')">
                        Dashboard
                    </x-nav-link>
                    <x-nav-link :href="route('aset.index')" :active="request()->routeIs('aset.*')">
                        Aset
                    </x-nav-link>
                    <x-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')">
                        Peminjaman
                    </x-nav-link>

                    @if (auth()->user()->isAdmin())
                        <x-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori.*')">
                            Kategori
                        </x-nav-link>
                        <x-nav-link :href="route('lokasi.index')" :active="request()->routeIs('lokasi.*')">
                            Lokasi
                        </x-nav-link>
                        <x-nav-link :href="route('perawatan.index')" :active="request()->routeIs('perawatan.*')">
                            Perawatan
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden items-center gap-4 md:flex">
                <div class="text-right">
                    <p class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()->role }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="text-sm text-slate-600 hover:text-indigo-700">
                    Profil
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-slate-600 hover:text-red-700">
                        Keluar
                    </button>
                </form>
            </div>

            <button type="button" @click="open = ! open" class="inline-flex items-center rounded-md p-2 text-slate-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-indigo-500 md:hidden" :aria-expanded="open.toString()" aria-label="Buka navigasi">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <div x-show="open" x-cloak class="border-t border-slate-200 px-4 pb-4 pt-2 md:hidden">
        <div class="space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard', 'dashboard.admin', 'dashboard.peminjam')">
                Dashboard
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('aset.index')" :active="request()->routeIs('aset.*')">
                Aset
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('peminjaman.index')" :active="request()->routeIs('peminjaman.*')">
                Peminjaman
            </x-responsive-nav-link>
            @if (auth()->user()->isAdmin())
                <x-responsive-nav-link :href="route('kategori.index')" :active="request()->routeIs('kategori.*')">
                    Kategori
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('lokasi.index')" :active="request()->routeIs('lokasi.*')">
                    Lokasi
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('perawatan.index')" :active="request()->routeIs('perawatan.*')">
                    Perawatan
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">
                Profil
            </x-responsive-nav-link>
        </div>

        <div class="mt-3 border-t border-slate-200 pt-3">
            <p class="text-sm font-medium text-slate-800">{{ auth()->user()->name }}</p>
            <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="text-sm font-medium text-red-700">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
