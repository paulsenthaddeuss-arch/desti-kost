@extends('layouts.app')

@section('title', 'Profil DestiKost')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Profil & Informasi {{ $kos->name }}</h1>

    <form method="POST" action="{{ route('admin.kos-profile.update') }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700">Nama Kos</label>
            <input type="text" name="name" value="{{ old('name', $kos->name) }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Kota</label>
                <input type="text" name="city" value="{{ old('city', $kos->city) }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Jenis Kos</label>
                <select name="gender_type" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                    <option value="campur" @selected(old('gender_type', $kos->gender_type) === 'campur')>Campur</option>
                    <option value="putra" @selected(old('gender_type', $kos->gender_type) === 'putra')>Putra</option>
                    <option value="putri" @selected(old('gender_type', $kos->gender_type) === 'putri')>Putri</option>
                </select>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Alamat Lengkap</label>
            <input type="text" name="address" value="{{ old('address', $kos->address) }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Deskripsi DestiKost</label>
            <textarea name="description" rows="4" class="mt-1 w-full rounded-lg border-slate-300 text-sm">{{ old('description', $kos->description) }}</textarea>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Foto Utama Kos (Opsional)</label>
            <input type="file" name="photo" accept="image/*" class="mt-1 block w-full text-sm text-slate-600">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-2">Fasilitas Umum Kos</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach ($facilities as $facility)
                    <label class="flex items-center gap-2 text-sm text-slate-700">
                        <input type="checkbox" name="facilities[]" value="{{ $facility->id }}" @checked(in_array($facility->id, old('facilities', $selectedFacilities))) class="rounded border-slate-300 text-indigo-600">
                        <span>{{ $facility->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="flex justify-end pt-2">
            <button type="submit" class="px-5 py-2.5 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Simpan Profil DestiKost</button>
        </div>
    </form>
</div>
@endsection
