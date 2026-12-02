<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\RoomApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $applications = RoomApplication::with(['room.kos', 'payment', 'rental'])
            ->where('user_id', $user->id)
            ->latest('application_date')
            ->get();

        $rentals = Rental::with(['room.kos.owner', 'payment', 'review', 'complaints'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('penyewa.rentals.index', compact('applications', 'rentals'));
    }

    public function invoice(Payment $payment): View
    {
        Gate::authorize('pay', $payment);
        $payment->load(['user', 'application.room.kos.owner', 'rental']);

        return view('penyewa.rentals.invoice', compact('payment'));
    }
}
