<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use App\Services\BookingPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function __construct(private readonly BookingPaymentService $bookingService)
    {
    }

    public function index(): View
    {
        $rentals = Rental::with(['user', 'room', 'payment', 'review'])
            ->latest()
            ->paginate(12);

        return view('admin.rentals.index', compact('rentals'));
    }

    public function complete(Rental $rental): RedirectResponse
    {
        $this->bookingService->completeRental($rental);

        return back()->with('status', 'Kontrak sewa ditandai selesai dan kamar kembali tersedia.');
    }
}
