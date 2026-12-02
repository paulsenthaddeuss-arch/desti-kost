@extends('layouts.app')

@section('title', 'Kamar '.$room->room_number.' - '.$room->kos->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex items-center gap-2 text-sm text-slate-500">
        <a href="{{ route('home') }}" class="hover:text-indigo-600">{{ $room->kos->name }}</a>
        <span>/</span>
        <span class="text-slate-800 font-medium">Kamar {{ $room->room_number }}</span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-5">
        <div class="lg:col-span-2 h-64 lg:h-auto bg-slate-200">
            @if ($room->photo)
                <img src="{{ Storage::url($room->photo) }}" alt="Kamar {{ $room->room_number }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-indigo-100 to-slate-200 text-indigo-800 p-6 text-center">
                    <span class="text-xs uppercase font-semibold">{{ $room->type }}</span>
                    <span class="text-3xl font-bold mt-1">Kamar {{ $room->room_number }}</span>
                </div>
            @endif
        </div>

        <div class="lg:col-span-3 p-6 sm:p-8 flex flex-col justify-between space-y-5">
            <div>
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase bg-indigo-50 text-indigo-700">{{ $room->type }}</span>
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold uppercase
                        {{ $room->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : ($room->status === 'terisi' ? 'bg-slate-200 text-slate-700' : 'bg-amber-100 text-amber-800') }}">
                        {{ $room->status }}
                    </span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-slate-900">Kamar {{ $room->room_number }} &middot; {{ $room->kos->name }}</h1>
                <p class="text-xl font-bold text-indigo-700 mt-2">Rp {{ number_format($room->price, 0, ',', '.') }} / bulan</p>
                <p class="text-sm text-slate-600 mt-3 leading-relaxed">{{ $room->description ?: 'Kamar bersih dan nyaman di lingkungan DestiKost.' }}</p>

                <div class="mt-5">
                    <h2 class="text-sm font-semibold text-slate-900 mb-2">Fasilitas Kamar</h2>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($room->facilities as $facility)
                            <span class="px-3 py-1 rounded-lg bg-indigo-50 text-indigo-700 text-xs font-medium">{{ $facility->name }}</span>
                        @empty
                            <span class="text-xs text-slate-400">Belum ada fasilitas kamar terdaftar.</span>
                        @endforelse
                    </div>
                </div>

                <div class="mt-4">
                    <h2 class="text-sm font-semibold text-slate-900 mb-2">Fasilitas Umum {{ $room->kos->name }}</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($room->kos->facilities as $facility)
                            <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">{{ $facility->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                <div class="text-xs text-slate-500">
                    Lokasi: <strong class="text-slate-700">{{ $room->kos->address }}, {{ $room->kos->city }}</strong>
                </div>

                @if ($room->isAvailable())
                    @auth
                        @if (auth()->user()->isPenyewa())
                            <a href="{{ route('penyewa.bookings.create', $room) }}" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                                Ajukan Pendaftaran Kamar
                            </a>
                        @else
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold text-slate-700">Edit Kamar</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">
                            Masuk untuk Daftar Kamar
                        </a>
                    @endauth
                @else
                    <button disabled class="px-4 py-2.5 rounded-lg bg-slate-200 text-slate-500 text-sm font-semibold cursor-not-allowed">Kamar Tidak Tersedia</button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
