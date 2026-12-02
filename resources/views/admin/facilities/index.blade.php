@extends('layouts.app')

@section('title', 'Master Data Fasilitas')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <h1 class="text-2xl font-bold text-slate-900">Master Data Fasilitas</h1>

    <form method="POST" action="{{ route('admin.facilities.store') }}" class="bg-white rounded-xl border border-slate-200 p-5 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
        @csrf
        <div class="sm:col-span-2">
            <label class="block text-xs font-semibold text-slate-600 mb-1">Nama Fasilitas</label>
            <input type="text" name="name" required placeholder="Contoh: Smart TV, Parkir Sepeda" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-600 mb-1">Kategori</label>
            <select name="type" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="kamar">Fasilitas Kamar</option>
                <option value="umum">Fasilitas Umum Kos</option>
            </select>
        </div>
        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 px-4 rounded-lg">Tambah</button>
    </form>

    <div class="bg-white rounded-xl border border-slate-200 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                <tr>
                    <th class="px-4 py-3">Nama Fasilitas</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($facilities as $facility)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $facility->name }}</td>
                        <td class="px-4 py-3 uppercase text-xs font-semibold text-indigo-700">{{ $facility->type }}</td>
                        <td class="px-4 py-3 text-right">
                            <form method="POST" action="{{ route('admin.facilities.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline text-xs font-semibold">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $facilities->links() }}
</div>
@endsection
