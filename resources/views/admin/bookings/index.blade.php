@extends('layouts.app')

@section('title', 'Manajemen Pendaftaran Kamar')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manajemen Pendaftaran Kamar</h1>
            <p class="text-sm text-slate-500">Setujui, tolak, atau batalkan pengajuan pendaftaran kamar dari calon penghuni DestiKost.</p>
        </div>
        <form method="GET" class="flex gap-2">
            <select name="status" class="rounded-lg border-slate-300 text-sm">
                <option value="">Semua Status</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold">Filter</button>
        </form>
    </div>

    <div class="space-y-4">
        @forelse ($applications as $app)
            <div x-data="{ showReject: false }" class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase
                                {{ $app->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($app->status === 'pending' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                                {{ $app->status }}
                            </span>
                            <span class="text-xs text-slate-500">Diajukan {{ $app->application_date->format('d/m/Y H:i') }}</span>
                        </div>
                        <h2 class="font-bold text-slate-900 mt-1">{{ $app->user->name }} ({{ $app->user->phone ?? $app->user->email }})</h2>
                        <p class="text-sm text-slate-600">Kamar {{ $app->room->room_number }} ({{ $app->room->type }})</p>
                        <p class="text-xs text-slate-500 mt-1">Mulai: {{ $app->start_date->format('d/m/Y') }} &middot; Durasi: {{ $app->duration_months }} bulan &middot; Total: <strong class="text-indigo-700">Rp {{ number_format($app->total_price, 0, ',', '.') }}</strong></p>
                        @if ($app->notes)
                            <p class="text-xs text-slate-600 mt-1 italic">Catatan pendaftar: "{{ $app->notes }}"</p>
                        @endif
                        @if ($app->rejection_reason)
                            <p class="text-xs text-rose-600 mt-1">Alasan ditolak: {{ $app->rejection_reason }}</p>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($app->status === 'pending')
                            <form method="POST" action="{{ route('admin.bookings.approve', $app) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold hover:bg-emerald-700">Setujui</button>
                            </form>
                            <button type="button" @click="showReject = !showReject" class="px-3 py-2 rounded-lg bg-rose-600 text-white text-xs font-semibold hover:bg-rose-700">Tolak</button>
                        @endif

                        @if (in_array($app->status, ['pending', 'approved']) && ! $app->rental)
                            <form method="POST" action="{{ route('admin.bookings.cancel', $app) }}" onsubmit="return confirm('Batalkan pendaftaran ini?')">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="px-3 py-2 rounded-lg border border-slate-300 text-slate-700 text-xs font-semibold hover:bg-slate-100">Batalkan</button>
                            </form>
                        @endif
                    </div>
                </div>

                <form x-show="showReject" x-cloak method="POST" action="{{ route('admin.bookings.reject', $app) }}" class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row gap-2">
                    @csrf
                    @method('PATCH')
                    <input type="text" name="rejection_reason" required placeholder="Tuliskan alasan penolakan..." class="flex-1 rounded-lg border-slate-300 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 text-white text-xs font-semibold">Kirim Penolakan</button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Belum ada pendaftaran kamar.</div>
        @endforelse
    </div>

    {{ $applications->links() }}
</div>
@endsection
