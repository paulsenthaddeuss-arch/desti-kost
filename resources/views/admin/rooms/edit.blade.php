@extends('layouts.app')

@section('title', 'Edit Kamar '.$room->room_number)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Kamar {{ $room->room_number }} ({{ $room->kos->name }})</h1>

    <form method="POST" action="{{ route('admin.rooms.update', $room) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Nomor Kamar</label>
                <input type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Tipe Kamar</label>
                <input type="text" name="type" value="{{ old('type', $room->type) }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Harga Sewa / Bulan (Rp)</label>
                <input type="number" name="price" value="{{ old('price', (int) $room->price) }}" required min="10000" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Status</label>
                <select name="status" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                    <option value="tersedia" @selected(old('status', $room->status) === 'tersedia')>Tersedia</option>
                    <option value="terisi" @selected(old('status', $room->status) === 'terisi')>Terisi</option>
                    <option value="maintenance" @selected(old('status', $room->status) === 'maintenance')>Maintenance</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Deskripsi Kamar</label>
            <textarea name="description" rows="3" class="mt-1 w-full rounded-lg border-slate-300 text-sm">{{ old('description', $room->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Ganti Foto Kamar (Opsional)</label>
            <input type="file" name="photo" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Fasilitas Kamar</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach ($facilities as $facility)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" @checked(in_array($facility->id, old('facilities', $selectedFacilities))) class="rounded border-slate-300 text-indigo-600">
                        <span>{{ $facility->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.rooms.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Perbarui Kamar</button>
        </div>
    </form>
</div>
@endsection
