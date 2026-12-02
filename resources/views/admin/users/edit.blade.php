@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-6">Edit Pengguna: {{ $user->name }}</h1>

    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="mt-1 w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Role</label>
                <select name="role" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                    <option value="penyewa" @selected(old('role', $user->role) === 'penyewa')>Penyewa</option>
                    <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Nomor HP</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Alamat</label>
            <input type="text" name="address" value="{{ old('address', $user->address) }}" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
            </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Perbarui</button>
        </div>
    </form>
</div>
@endsection
