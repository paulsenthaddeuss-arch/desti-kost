@extends('layouts.app')

@section('title', 'Kelola Kamar DestiKost')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Manajemen Kamar {{ $kos->name ?? 'DestiKost' }}</h1>
            <p class="text-sm text-slate-500">Tambah, ubah, perbarui tarif, fasilitas, dan status ketersediaan kamar.</p>
        </div>
        <a href="{{ route('admin.rooms.create') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">+ Tambah Kamar</a>
    </div>

    <form method="GET" class="bg-white rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nomor kamar atau tipe..." class="flex-1 rounded-lg border-slate-300 text-sm">
        <select name="status" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Status</option>
            <option value="tersedia" @selected(request('status') === 'tersedia')>Tersedia</option>
            <option value="terisi" @selected(request('status') === 'terisi')>Terisi</option>
            <option value="maintenance" @selected(request('status') === 'maintenance')>Maintenance</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-semibold">Filter</button>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nomor</th>
                    <th class="px-4 py-3">Tipe</th>
                    <th class="px-4 py-3">Harga / Bulan</th>
                    <th class="px-4 py-3">Fasilitas Kamar</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($rooms as $room)
                    <tr>
                        <td class="px-4 py-3 font-semibold text-slate-900">Kamar {{ $room->room_number }}</td>
                        <td class="px-4 py-3">{{ $room->type }}</td>
                        <td class="px-4 py-3 font-semibold text-indigo-700">Rp {{ number_format($room->price, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-1">
                                @foreach ($room->facilities as $f)
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-xs">{{ $f->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold uppercase
                                {{ $room->status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : ($room->status === 'terisi' ? 'bg-slate-200 text-slate-700' : 'bg-amber-100 text-amber-800') }}">
                                {{ $room->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="text-indigo-600 hover:underline text-xs font-semibold">Edit</a>
                            <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" class="inline" onsubmit="return confirm('Hapus kamar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline text-xs font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada kamar terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $rooms->links() }}
</div>
@endsection
