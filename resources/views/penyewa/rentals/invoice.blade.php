@extends('layouts.app')

@section('title', 'Invoice '.$payment->invoice_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('penyewa.rentals.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">&larr; Kembali ke Sewa Saya</a>
        <button onclick="window.print()" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-xs font-semibold text-slate-700 hover:bg-slate-100">Cetak Invoice</button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-8 shadow-sm space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-200 pb-6">
            <div>
                <h1 class="text-2xl font-bold text-indigo-700">DestiKost Invoice</h1>
                <p class="text-sm text-slate-500 mt-1">No. Invoice: <strong class="text-slate-900">{{ $payment->invoice_number }}</strong></p>
            </div>
            <div class="sm:text-right">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase
                    {{ $payment->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($payment->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                    Status: {{ $payment->status }}
                </span>
                @if ($payment->rental)
                    <p class="text-xs text-slate-500 mt-1">Kontrak: {{ $payment->rental->contract_number }}</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 text-sm">
            <div>
                <p class="text-xs font-semibold uppercase text-slate-400">Ditagihkan Kepada</p>
                <p class="font-bold text-slate-900 mt-1">{{ $payment->user->name }}</p>
                <p class="text-slate-600">{{ $payment->user->email }}</p>
                <p class="text-slate-600">{{ $payment->user->phone ?? '-' }}</p>
            </div>
            <div>
                <p class="text-xs font-semibold uppercase text-slate-400">Properti & Pemilik</p>
                <p class="font-bold text-slate-900 mt-1">{{ $payment->application->room->kos->name }}</p>
                <p class="text-slate-600">Pemilik: {{ $payment->application->room->kos->owner->name }}</p>
                <p class="text-slate-600">{{ $payment->application->room->kos->address }}</p>
            </div>
        </div>

        <table class="w-full text-sm border-t border-b border-slate-200">
            <thead>
                <tr class="text-left text-xs uppercase text-slate-500 border-b border-slate-200">
                    <th class="py-3">Deskripsi</th>
                    <th class="py-3">Periode</th>
                    <th class="py-3 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="py-4">
                        <p class="font-semibold text-slate-900">Sewa Kamar {{ $payment->application->room->room_number }} ({{ $payment->application->room->type }})</p>
                        <p class="text-xs text-slate-500">{{ $payment->application->duration_months }} bulan &times; Rp {{ number_format($payment->application->room->price, 0, ',', '.') }}</p>
                    </td>
                    <td class="py-4 text-slate-600">Mulai {{ $payment->application->start_date->format('d/m/Y') }}</td>
                    <td class="py-4 text-right font-bold text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="flex items-center justify-between text-base font-bold">
            <span>Total Pembayaran</span>
            <span class="text-indigo-700 text-xl">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span>
        </div>

        @if (in_array($payment->status, ['unpaid', 'rejected']))
            <div class="pt-4 border-t border-slate-200 flex justify-end">
                <a href="{{ route('penyewa.payments.create', $payment) }}" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Upload Bukti Pembayaran</a>
            </div>
        @endif
    </div>
</div>
@endsection
