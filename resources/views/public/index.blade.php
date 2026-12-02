@extends('layouts.app')

@section('title', ($kos->name ?? 'DestiKost').' - Pendaftaran Kamar Kos')

@section('content')
<div class="bg-gradient-to-br from-indigo-700 via-indigo-600 to-violet-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <div class="lg:col-span-2">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="px-3 py-1 rounded-full bg-white/15 text-xs font-semibold tracking-wide uppercase">
                        {{ $kos ? 'Kos '.ucfirst($kos->gender_type) : 'DestiKost' }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-emerald-500/90 text-xs font-semibold">
                        {{ $availableCount }} dari {{ $totalRoomsCount }} Kamar Tersedia
                    </span>
                    @if ($kos && $kos->reviews_count > 0)
                        <span class="px-3 py-1 rounded-full bg-amber-400/95 text-slate-900 text-xs font-bold">
                            ★ {{ number_format($kos->reviews_avg_rating, 1) }} ({{ $kos->reviews_count }} ulasan)
                        </span>
                    @endif
                </div>
                <h1 class="text-3xl sm:text-4xl font-bold leading-tight">
                    Selamat Datang di {{ $kos->name ?? 'DestiKost' }}
                </h1>
                <p class="mt-2 text-indigo-100 text-sm sm:text-base">
                    {{ $kos->address ?? '' }}{{ $kos?->city ? ', '.$kos->city : '' }}
                </p>
                <p class="mt-3 text-indigo-100 text-sm sm:text-base max-w-2xl">
                    {{ $kos->description ?? 'Hunian kos modern yang nyaman, aman, dan strategis. Pilih kamar tersedia dan lakukan pendaftaran secara online.' }}
                </p>

                @if ($kos && $kos->facilities->isNotEmpty())
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($kos->facilities as $facility)
                            <span class="px-3 py-1 rounded-lg bg-white/15 text-white text-xs font-medium">{{ $facility->name }}</span>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($kos?->photo)
                <div class="rounded-2xl overflow-hidden shadow-xl border border-white/20 h-56 lg:h-64">
                    <img src="{{ Storage::url($kos->photo) }}" alt="{{ $kos->name }}" class="w-full h-full object-cover">
                </div>
            @endif
        </div>

        <form method="GET" action="{{ route('home') }}" class="mt-8 bg-white text-slate-800 rounded-2xl shadow-lg p-4 sm:p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-slate-500 mb-1">Cari Kamar</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor kamar, AC, balkon..." class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Tipe Kamar</label>
                <select name="room_type" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Tipe</option>
                    @foreach ($roomTypes as $type)
                        <option value="{{ $type }}" @selected(request('room_type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Status</option>
                    <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
                    <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
                    <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-500 mb-1">Fasilitas Kamar</label>
                <select name="facility_id" class="w-full rounded-lg border-slate-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="">Semua Fasilitas</option>
                    @foreach ($roomFacilities as $facility)
                        <option value="{{ $facility->id }}" @selected((string) request('facility_id') === (string) $facility->id)>{{ $facility->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm py-2.5 px-4 rounded-lg transition">
                    Cari
                </button>
                <a href="{{ route('home') }}" class="px-3 py-2.5 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 hover:bg-slate-100">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
    <div>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-bold text-slate-900">Katalog Kamar {{ $kos->name ?? 'DestiKost' }} ({{ $rooms->total() }})</h2>
        </div>

        @if ($rooms->isEmpty())
            <div class="bg-white border border-slate-200 rounded-xl p-10 text-center text-slate-500">
                Tidak ada kamar yang sesuai dengan filter pencarian Anda.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($rooms as $room)
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col hover:shadow-md transition">
                        <div class="relative h-44 bg-slate-200">
                            @if ($room->photo)
                                <img src="{{ Storage::url($room->photo) }}" alt="Kamar {{ $room->room_number }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-indigo-50 to-slate-200 text-indigo-800 px-4 text-center">
                                    <span class="text-xs uppercase font-semibold tracking-wider text-indigo-500">{{ $room->type }}</span>
                                    <span class="text-2xl font-bold mt-1">Kamar {{ $room->room_number }}</span>
                                </div>
                            @endif
                            <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full text-xs font-semibold uppercase shadow-sm
                                {{ $room->status === 'tersedia' ? 'bg-emerald-600 text-white' : ($room->status === 'terisi' ? 'bg-slate-700 text-white' : 'bg-amber-500 text-white') }}">
                                {{ $room->status }}
                            </span>
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="font-bold text-lg text-slate-900">Kamar {{ $room->room_number }}</h3>
                                    <p class="text-xs text-slate-500">{{ $room->type }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="font-bold text-indigo-700 text-base">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
                                    <span class="text-xs text-slate-400 block">/ bulan</span>
                                </div>
                            </div>

                            <p class="mt-2 text-xs text-slate-600 line-clamp-2">{{ $room->description ?: 'Kamar nyaman siap huni di DestiKost.' }}</p>

                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @foreach ($room->facilities->take(4) as $facility)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs">{{ $facility->name }}</span>
                                @endforeach
                            </div>

                            <div class="mt-auto pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                                <a href="{{ route('kamar.show', $room) }}" class="text-sm font-semibold text-slate-700 hover:text-indigo-700">Detail Kamar</a>
                                @if ($room->isAvailable())
                                    @auth
                                        @if (auth()->user()->isPenyewa())
                                            <a href="{{ route('penyewa.bookings.create', $room) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                                                Daftar Kamar
                                            </a>
                                        @else
                                            <a href="{{ route('admin.rooms.edit', $room) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700">Kelola</a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                                            Masuk & Daftar
                                        </a>
                                    @endauth
                                @else
                                    <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-500 text-xs font-semibold">Tidak Tersedia</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>

    @if ($kos && $kos->reviews->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h2 class="text-xl font-bold text-slate-900 mb-4">Ulasan Penghuni {{ $kos->name }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($kos->reviews as $review)
                    <div class="rounded-xl bg-slate-50 p-4 border border-slate-100">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-slate-900 text-sm">{{ $review->user->name }}</span>
                            <span class="text-amber-600 font-semibold text-sm">★ {{ $review->rating }}/5</span>
                        </div>
                        <p class="text-sm text-slate-600 mt-1">{{ $review->comment }}</p>
                        <span class="text-xs text-slate-400">{{ $review->created_at->translatedFormat('d M Y') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
