@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Verifikasi Pembayaran Penghuni</h1>
            <p class="text-sm text-slate-500">Periksa bukti transfer dari penghuni untuk mengaktifkan kontrak sewa kamar.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Semua Status</option>
                <option value="unpaid" @selected(request('status') === 'unpaid')>Unpaid</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending Verifikasi</option>
                <option value="verified" @selected(request('status') === 'verified')>Verified</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold">Filter</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($payments as $payment)
            <div class="bg-white rounded-xl border border-slate-200 p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-indigo-700 text-sm">{{ $payment->invoice_number }}</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase
                            {{ $payment->status === 'verified' ? 'bg-emerald-100 text-emerald-800' : ($payment->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-700') }}">
                            {{ $payment->status }}
                        </span>
                    </div>
                    <p class="font-semibold text-slate-900 mt-1">{{ $payment->user->name }} &middot; Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-500">Kamar {{ $payment->application->room->room_number }} ({{ $payment->application->room->type }}) &middot; Metode: {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</p>
                    @if ($payment->proof_path)
                        <a href="{{ Storage::url($payment->proof_path) }}" target="_blank" class="inline-block mt-2 text-xs font-semibold text-indigo-600 hover:underline">
                            Lihat Bukti Pembayaran &rarr;
                        </a>
                    @else
                        <span class="inline-block mt-2 text-xs text-slate-400">Belum ada bukti yang diunggah.</span>
                    @endif
                </div>

                @if (in_array($payment->status, ['pending', 'unpaid']))
                    <div class="flex flex-wrap items-center gap-2">
                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="verify">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">Verifikasi & Aktifkan Sewa</button>
                        </form>
                        <form method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="action" value="reject">
                            <input type="hidden" name="notes" value="Bukti transfer tidak valid atau nominal tidak sesuai.">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700">Tolak Bukti</button>
                        </form>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Belum ada data pembayaran.</div>
        @endforelse
    </div>

    {{ $payments->links() }}
</div>
@endsection
