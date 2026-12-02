<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\UploadPaymentProofRequest;
use App\Models\Payment;
use App\Services\BookingPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly BookingPaymentService $bookingService)
    {
    }

    public function create(Payment $payment): View
    {
        Gate::authorize('pay', $payment);
        $payment->load(['application.room.kos.owner']);

        return view('penyewa.payments.create', compact('payment'));
    }

    public function store(UploadPaymentProofRequest $request, Payment $payment): RedirectResponse
    {
        Gate::authorize('pay', $payment);
        $data = $request->validated();

        $this->bookingService->uploadPaymentProof($payment, $request->file('proof'), $data);

        return redirect()->route('penyewa.rentals.index')
            ->with('status', "Bukti pembayaran {$payment->invoice_number} berhasil diunggah. Menunggu konfirmasi pemilik.");
    }
}
