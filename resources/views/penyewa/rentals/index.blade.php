@extends('layouts.app')

@section('title', 'Sewa Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Sewa Saya</h1>
            <p class="text-sm text-slate-500">Pantau status pengajuan booking, tagihan invoice, kontrak aktif, keluhan, dan ulasan.</p>
        </div>
        <a href="{{ route('home') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Lihat Kamar DestiKost</a>
    </div>

    <section class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Riwayat Pengajuan & Tagihan Pembayaran</h2>
        @forelse ($applications as $app)
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase
                            {{ $app->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($app->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                            Booking: {{ $app->status }}
                        </span>
                        @if ($app->payment)
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase bg-indigo-50 text-indigo-700">
                                {{ $app->payment->invoice_number }} &middot; Bayar: {{ $app->payment->status }}
                            </span>
                        @endif
                    </div>
                    <h3 class="font-bold text-slate-900 mt-1">{{ $app->room->kos->name }} &middot; Kamar {{ $app->room->room_number }}</h3>
                    <p class="text-xs text-slate-500">Mulai {{ $app->start_date->format('d/m/Y') }} &middot; {{ $app->duration_months }} bulan &middot; Total Rp {{ number_format($app->total_price, 0, ',', '.') }}</p>
                    @if ($app->rejection_reason)
                        <p class="text-xs text-rose-600 mt-1">Alasan penolakan: {{ $app->rejection_reason }}</p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @if ($app->payment)
                        <a href="{{ route('penyewa.invoice.show', $app->payment) }}" class="px-3 py-2 rounded-lg border border-slate-300 text-xs font-semibold text-slate-700 hover:bg-slate-100">Lihat Invoice</a>
                        @if (in_array($app->payment->status, ['unpaid', 'rejected']))
                            <a href="{{ route('penyewa.payments.create', $app->payment) }}" class="px-3 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">Upload Bukti Bayar</a>
                        @endif
                    @endif

                    @if ($app->status === 'pending')
                        <form method="POST" action="{{ route('penyewa.bookings.cancel', $app) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-3 py-2 rounded-lg border border-rose-300 text-rose-700 text-xs font-semibold hover:bg-rose-50">Batalkan</button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Anda belum memiliki pengajuan sewa.</div>
        @endforelse
    </section>

    <section class="space-y-4">
        <h2 class="text-lg font-bold text-slate-900">Kontrak Sewa, Keluhan & Review</h2>
        @forelse ($rentals as $rental)
            <div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-xs font-semibold text-indigo-700">{{ $rental->contract_number }}</span>
                        <h3 class="font-bold text-lg text-slate-900">{{ $rental->room->kos->name }} &middot; Kamar {{ $rental->room->room_number }}</h3>
                        <p class="text-xs text-slate-500">Periode Kontrak: {{ $rental->start_date->format('d/m/Y') }} s.d {{ $rental->end_date->format('d/m/Y') }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold uppercase self-start
                        {{ $rental->status === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                        {{ $rental->status }}
                    </span>
                </div>

                @if ($rental->status === 'active')
                    <div class="pt-4 border-t border-slate-100">
                        <h4 class="text-sm font-semibold text-slate-800 mb-2">Laporkan Keluhan Fasilitas / Perbaikan</h4>
                        <form method="POST" action="{{ route('penyewa.complaints.store', $rental) }}" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                            @csrf
                            <input type="text" name="title" required placeholder="Judul keluhan (mis. Keran bocor)" class="rounded-lg border-slate-300 text-sm">
                            <input type="text" name="description" required placeholder="Detail keluhan..." class="rounded-lg border-slate-300 text-sm">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-amber-600 text-white text-xs font-semibold hover:bg-amber-700">Kirim Keluhan</button>
                        </form>

                        @if ($rental->complaints->isNotEmpty())
                            <div class="mt-3 space-y-1.5">
                                @foreach ($rental->complaints as $c)
                                    <div class="text-xs bg-slate-50 rounded-lg px-3 py-2 flex items-center justify-between">
                                        <span><strong>{{ $c->title }}</strong>: {{ $c->description }} @if($c->resolution_notes) &mdash; <em>{{ $c->resolution_notes }}</em> @endif</span>
                                        <span class="uppercase font-semibold text-indigo-700">{{ str_replace('_', ' ', $c->status) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endif

                @if ($rental->status === 'completed')
                    <div class="pt-4 border-t border-slate-100">
                        @if ($rental->review)
                            <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-sm">
                                <p class="font-semibold text-amber-900">Ulasan Anda: ★ {{ $rental->review->rating }}/5</p>
                                <p class="text-amber-800 text-xs mt-1">{{ $rental->review->comment }}</p>
                            </div>
                        @else
                            <h4 class="text-sm font-semibold text-slate-800 mb-2">Beri Rating & Ulasan Kos</h4>
                            <form method="POST" action="{{ route('penyewa.reviews.store', $rental) }}" class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                                @csrf
                                <select name="rating" class="rounded-lg border-slate-300 text-sm">
                                    <option value="5">5 - Sangat Puas</option>
                                    <option value="4">4 - Puas</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="2">2 - Kurang</option>
                                    <option value="1">1 - Buruk</option>
                                </select>
                                <input type="text" name="comment" placeholder="Bagikan pengalaman tinggal Anda..." class="sm:col-span-2 rounded-lg border-slate-300 text-sm">
                                <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">Kirim Review</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Belum ada kontrak sewa.</div>
        @endforelse
    </section>
</div>
@endsection
