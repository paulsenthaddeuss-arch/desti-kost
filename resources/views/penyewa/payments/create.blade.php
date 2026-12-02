@extends('layouts.app')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('penyewa.rentals.index') }}" class="text-xs font-semibold text-indigo-600 hover:underline">&larr; Kembali ke Sewa Saya</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Upload Bukti Pembayaran</h1>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 p-5 space-y-1 text-sm">
        <p>Invoice: <strong class="text-indigo-700">{{ $payment->invoice_number }}</strong></p>
        <p>Kamar: <strong>{{ $payment->application->room->kos->name }} - Kamar {{ $payment->application->room->room_number }}</strong></p>
        <p>Total Tagihan: <strong class="text-slate-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</strong></p>
        <p class="text-xs text-slate-500 pt-1">Silakan transfer ke rekening pengelola {{ $payment->application->room->kos->name }} ({{ $payment->application->room->kos->owner->phone ?? 'Hubungi Admin' }}) lalu unggah bukti transfer di bawah ini.</p>
    </div>

    <form method="POST" action="{{ route('penyewa.payments.store', $payment) }}" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-slate-700">Metode Pembayaran</label>
            <select name="payment_method" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                <option value="transfer_bank" @selected(old('payment_method', $payment->payment_method) === 'transfer_bank')>Transfer Bank</option>
                <option value="qris" @selected(old('payment_method', $payment->payment_method) === 'qris')>QRIS</option>
                <option value="e_wallet" @selected(old('payment_method', $payment->payment_method) === 'e_wallet')>E-Wallet</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">File Bukti Pembayaran (JPG, PNG, PDF - max 2MB)</label>
            <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" required class="mt-1 block w-full text-sm text-slate-600">
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700">Catatan Tambahan (Opsional)</label>
            <textarea name="notes" rows="2" placeholder="Nama pengirim / bank asal..." class="mt-1 w-full rounded-lg border-slate-300 text-sm">{{ old('notes') }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('penyewa.rentals.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm text-slate-700">Batal</a>
            <button type="submit" class="px-5 py-2 rounded-lg bg-indigo-600 text-white text-sm font-semibold hover:bg-indigo-700">Kirim Bukti Pembayaran</button>
        </div>
    </form>
</div>
@endsection
