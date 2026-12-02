@extends('layouts.app')

@section('title', 'Keluhan & Maintenance')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Laporan Keluhan & Perbaikan Kamar</h1>
        <p class="text-sm text-slate-500">Tindak lanjuti keluhan fasilitas atau maintenance dari penghuni DestiKost.</p>
    </div>

    <div class="space-y-4">
        @forelse ($complaints as $complaint)
            <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-3">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="font-bold text-slate-900">{{ $complaint->title }}</h2>
                        <p class="text-xs text-slate-500">{{ $complaint->user->name }} &middot; Kamar {{ $complaint->room->room_number }} &middot; {{ $complaint->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase self-start
                        {{ $complaint->status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : ($complaint->status === 'in_progress' ? 'bg-amber-100 text-amber-800' : 'bg-rose-100 text-rose-800') }}">
                        {{ str_replace('_', ' ', $complaint->status) }}
                    </span>
                </div>
                <p class="text-sm text-slate-700">{{ $complaint->description }}</p>

                <form method="POST" action="{{ route('admin.complaints.update', $complaint) }}" class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-4 gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="rounded-lg border-slate-300 text-sm">
                        <option value="open" @selected($complaint->status === 'open')>Open</option>
                        <option value="in_progress" @selected($complaint->status === 'in_progress')>Sedang Ditangani</option>
                        <option value="resolved" @selected($complaint->status === 'resolved')>Selesai</option>
                    </select>
                    <input type="text" name="resolution_notes" value="{{ $complaint->resolution_notes }}" placeholder="Catatan perbaikan..." class="sm:col-span-2 rounded-lg border-slate-300 text-sm">
                    <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700">Simpan Status</button>
                </form>
            </div>
        @empty
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-slate-500">Belum ada laporan keluhan.</div>
        @endforelse
    </div>

    {{ $complaints->links() }}
</div>
@endsection
