<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg text-indigo-700">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-600 text-white text-sm font-bold">DK</span>
                    <span>DestiKost</span>
                </a>

                <div class="hidden md:flex items-center gap-1">
                    <a href="{{ route('home') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home', 'kamar.show') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Daftar Kamar
                    </a>

                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Dashboard</a>
                            <a href="{{ route('admin.kos-profile.edit') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.kos-profile.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Profil Kos</a>
                            <a href="{{ route('admin.rooms.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.rooms.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Kamar</a>
                            <a href="{{ route('admin.facilities.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.facilities.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Fasilitas</a>
                            <a href="{{ route('admin.bookings.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.bookings.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pendaftaran</a>
                            <a href="{{ route('admin.payments.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.payments.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Pembayaran</a>
                            <a href="{{ route('admin.rentals.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.rentals.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Kontrak</a>
                            <a href="{{ route('admin.complaints.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.complaints.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Keluhan</a>
                            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">User</a>
                            <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.reports.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Laporan</a>
                        @else
                            <a href="{{ route('penyewa.rentals.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('penyewa.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">Sewa Saya</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden md:flex items-center gap-3">
                @auth
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700 uppercase">
                        {{ auth()->user()->isAdmin() ? 'Admin' : 'Penghuni' }}
                    </span>
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm font-medium text-slate-700 hover:text-slate-900 focus:outline-none">
                                <span>{{ auth()->user()->name }}</span>
                                <svg class="ms-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Profil Akun</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-slate-700 hover:text-indigo-700 px-3 py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Daftar</a>
                @endauth
            </div>

            <div class="flex items-center md:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-500 hover:text-slate-700 hover:bg-slate-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-slate-200 bg-white">
        <div class="px-4 py-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Daftar Kamar</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Dashboard Admin</a>
                    <a href="{{ route('admin.kos-profile.edit') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Profil Kos</a>
                    <a href="{{ route('admin.rooms.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Kelola Kamar</a>
                    <a href="{{ route('admin.facilities.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Fasilitas</a>
                    <a href="{{ route('admin.bookings.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Pendaftaran</a>
                    <a href="{{ route('admin.payments.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Pembayaran</a>
                    <a href="{{ route('admin.rentals.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Kontrak</a>
                    <a href="{{ route('admin.complaints.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Keluhan</a>
                    <a href="{{ route('admin.users.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">User</a>
                    <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Laporan</a>
                @else
                    <a href="{{ route('penyewa.rentals.index') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Sewa Saya</a>
                @endif
                <div class="border-t border-slate-200 pt-2 mt-2">
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Profil ({{ auth()->user()->name }})</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-sm font-medium text-rose-600 hover:bg-rose-50">Keluar</button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-slate-700 hover:bg-slate-100">Masuk</a>
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-md text-sm font-medium text-indigo-700 hover:bg-indigo-50">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
