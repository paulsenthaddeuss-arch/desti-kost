@extends('layouts.app')

@section('title', 'Pendaftaran Kamar '.$room->room_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('kamar.show', $room) }}" class="text-xs font-semibold text-indigo-600 hover:underline">&larr; Kembali ke Detail Kamar {{ $room->room_number }}</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Form Pendaftaran Kamar {{ $room->kos->name }}</h1>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6 flex flex-col sm:flex-row justify-between gap-4">
        <div>
            <h2 class="font-bold text-lg text-slate-900">{{ $room->kos->name }} &middot; Kamar {{ $room->room_number }}</h2>
            <p class="text-sm text-slate-500">{{ $room->type }} &middot; {{ $room->kos->address }}, {{ $room->kos->city }}</p>
        </div>
        <div class="sm:text-right">
            <span class="text-xs text-slate-500 block">Tarif per Bulan</span>
            <span class="text-xl font-bold text-indigo-700">Rp {{ number_format($room->price, 0, ',', '.') }}</span>
        </div>
    </div>

    <form method="POST" action="{{ route('penyewa.bookings.store') }}"
          x-data="{ months: {{ (int) old('duration_months', 1) }}, price: {{ (int) $room->price }} }"
          class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        <input type="hidden" name="room_id" value="{{ $room->id }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Tanggal Mulai Sewa</label>
                <input type="date" name="start_date" value="{{ old('start_date', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Durasi Sewa (Bulan)</label>
                <input type="number" name="duration_months" x-model.number="months" min="1" max="24" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Catatan untuk Admin DestiKost (Opsional)</label>
            <textarea name="notes" rows="3" placeholder="Contoh: Rencana pindahan sore hari..." class="mt-1 w-full rounded-lg border-slate-300 text-sm">{{ old('notes') }}</textarea>
        </div>

        <div class="rounded-lg bg-indigo-50 border border-indigo-100 p-4 flex items-center justify-between">
            <span class="text-sm font-medium text-indigo-900">Estimasi Total Tagihan</span>
            <span class="text-xl font-bold text-indigo-700" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format((months || 1) * price)"></span>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('kamar.show', $room) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Kirim Pendaftaran Kamar</button>
        </div>
    </form>
</div>
@endsection
