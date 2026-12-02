@extends('layouts.app')

@section('title', 'Dashboard Admin DestiKost')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Pengelola {{ $kos->name ?? 'DestiKost' }}</h1>
            <p class="text-sm text-slate-500">Kelola kamar, pendaftaran penghuni, verifikasi pembayaran, keluhan, dan laporan pendapatan.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.kos-profile.edit') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">Profil DestiKost</a>
            <a href="{{ route('admin.rooms.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">+ Tambah Kamar</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <span class="text-xs font-semibold uppercase text-slate-500">Kamar Tersedia / Total</span>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['available_rooms'] }} <span class="text-base font-medium text-slate-500">/ {{ $stats['total_rooms'] }}</span></p>
            <p class="text-xs text-slate-500 mt-1">{{ $stats['occupied_rooms'] }} kamar sedang terisi</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <span class="text-xs font-semibold uppercase text-slate-500">Pendaftaran & Bukti Bayar</span>
            <p class="text-3xl font-bold text-amber-600 mt-1">{{ $stats['pending_bookings'] }} <span class="text-sm font-normal text-slate-500">/ {{ $stats['pending_payments'] }} bayar</span></p>
            <p class="text-xs text-slate-500 mt-1">Menunggu persetujuan / verifikasi</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <span class="text-xs font-semibold uppercase text-slate-500">Penghuni Aktif & Keluhan</span>
            <p class="text-3xl font-bold text-slate-900 mt-1">{{ $stats['active_tenants'] }} <span class="text-sm font-normal text-rose-600">({{ $stats['open_complaints'] }} keluhan)</span></p>
            <p class="text-xs text-slate-500 mt-1">Kontrak sewa berjalan</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 p-5">
            <span class="text-xs font-semibold uppercase text-slate-500">Pendapatan Bulan Ini</span>
            <p class="text-2xl font-bold text-indigo-700 mt-1">Rp {{ number_format($stats['monthly_revenue'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-500 mt-1">Total: Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900">Pendaftaran Kamar Terbaru</h2>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Kelola Pendaftaran</a>
            </div>
            @forelse ($recentBookings as $app)
                <div class="py-3 border-b border-slate-100 last:border-b-0 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-sm text-slate-900">{{ $app->user->name }}</p>
                        <p class="text-xs text-slate-500">Kamar {{ $app->room->room_number }} ({{ $app->room->type }}) &middot; {{ $app->duration_months }} bulan</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase bg-slate-100 text-slate-700">{{ $app->status }}</span>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada pendaftaran kamar.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-bold text-slate-900">Pembayaran Terbaru</h2>
                <a href="{{ route('admin.payments.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">Verifikasi Pembayaran</a>
            </div>
            @forelse ($recentPayments as $payment)
                <div class="py-3 border-b border-slate-100 last:border-b-0 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-sm text-slate-900">{{ $payment->invoice_number }}</p>
                        <p class="text-xs text-slate-500">{{ $payment->user->name }} &middot; Kamar {{ $payment->application->room->room_number }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-sm text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                        <span class="text-xs uppercase font-semibold {{ $payment->status === 'verified' ? 'text-emerald-600' : ($payment->status === 'pending' ? 'text-amber-600' : 'text-slate-500') }}">
                            {{ $payment->status }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada data pembayaran.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
