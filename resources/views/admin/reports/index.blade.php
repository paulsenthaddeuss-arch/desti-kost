@extends('layouts.app')

@section('title', 'Laporan Pendapatan DestiKost')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Laporan Pendapatan DestiKost ({{ $year }})</h1>
            <p class="text-sm text-slate-500">Kontrak Aktif: {{ $activeRentalsCount }} &middot; Akumulasi transaksi terverifikasi per bulan.</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <input type="number" name="year" value="{{ $year }}" class="w-28 rounded-lg border-slate-300 text-sm">
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold">Tampilkan</button>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-6">
        <span class="text-xs font-semibold uppercase text-slate-500">Total Pendapatan Terverifikasi Tahun {{ $year }}</span>
        <p class="text-3xl font-bold text-indigo-700 mt-1">Rp {{ number_format($totalYearRevenue, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Bulan</th>
                    <th class="px-4 py-3">Jumlah Transaksi</th>
                    <th class="px-4 py-3 text-right">Total Pendapatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($monthlySummary as $row)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $row['name'] }}</td>
                        <td class="px-4 py-3">{{ $row['transactions'] }} transaksi</td>
                        <td class="px-4 py-3 text-right font-semibold {{ $row['total'] > 0 ? 'text-emerald-700' : 'text-slate-400' }}">
                            Rp {{ number_format($row['total'], 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
