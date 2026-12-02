<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifyPaymentRequest;
use App\Models\Payment;
use App\Services\BookingPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function __construct(private readonly BookingPaymentService $bookingService)
    {
    }

    public function index(Request $request): View
    {
        $query = Payment::with(['user', 'application.room', 'rental']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $payments = $query->latest()->paginate(12)->withQueryString();

        return view('admin.payments.index', compact('payments'));
    }

    public function verify(VerifyPaymentRequest $request, Payment $payment): RedirectResponse
    {
        $data = $request->validated();

        $this->bookingService->verifyPayment(
            $payment,
            $request->user(),
            $data['action'],
            $data['notes'] ?? null
        );

        $message = $data['action'] === 'verify'
            ? 'Pembayaran diverifikasi. Kontrak sewa aktif dan status kamar diperbarui.'
            : 'Bukti pembayaran ditolak. Penyewa dapat mengunggah ulang bukti bayar.';

        return back()->with('status', $message);
    }
}
