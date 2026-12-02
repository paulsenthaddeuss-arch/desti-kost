@extends('layouts.app')

@section('title', 'Manajemen Kontrak Sewa')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Daftar Kontrak Sewa DestiKost</h1>
        <p class="text-sm text-slate-500">Kelola kontrak penghuni aktif dan selesaikan kontrak saat masa sewa berakhir.</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">No. Kontrak</th>
                    <th class="px-4 py-3">Penghuni</th>
                    <th class="px-4 py-3">Kamar</th>
                    <th class="px-4 py-3">Periode</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rentals as $rental)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-indigo-700">{{ $rental->contract_number }}</td>
                        <td class="px-4 py-3">{{ $rental->user->name }}</td>
                        <td class="px-4 py-3">Kamar {{ $rental->room->room_number }} ({{ $rental->room->type }})</td>
                        <td class="px-4 py-3">{{ $rental->start_date->format('d/m/Y') }} - {{ $rental->end_date->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 uppercase text-xs font-semibold">{{ $rental->status }}</td>
                        <td class="px-4 py-3 text-right">
                            @if ($rental->status === 'active')
                                <form method="POST" action="{{ route('admin.rentals.complete', $rental) }}" onsubmit="return confirm('Tandai kontrak selesai dan buka kamar kembali?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-800 text-white text-xs font-semibold hover:bg-slate-900">Selesaikan Kontrak</button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada kontrak sewa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $rentals->links() }}
</div>
@endsection
