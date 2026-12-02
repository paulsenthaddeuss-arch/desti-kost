<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Kos;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\RoomApplication;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $kos = Kos::first();

        $stats = [
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', Room::STATUS_TERSEDIA)->count(),
            'occupied_rooms' => Room::where('status', Room::STATUS_TERISI)->count(),
            'active_tenants' => Rental::where('status', Rental::STATUS_ACTIVE)->distinct('user_id')->count('user_id'),
            'pending_bookings' => RoomApplication::where('status', RoomApplication::STATUS_PENDING)->count(),
            'pending_payments' => Payment::where('status', Payment::STATUS_PENDING)->count(),
            'open_complaints' => Complaint::where('status', '!=', Complaint::STATUS_RESOLVED)->count(),
            'monthly_revenue' => (float) Payment::where('status', Payment::STATUS_VERIFIED)
                ->whereBetween('verified_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('amount'),
            'total_revenue' => (float) Payment::where('status', Payment::STATUS_VERIFIED)->sum('amount'),
        ];

        $recentBookings = RoomApplication::with(['user', 'room', 'payment'])
            ->latest('application_date')
            ->take(5)
            ->get();

        $recentPayments = Payment::with(['user', 'application.room'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('kos', 'stats', 'recentBookings', 'recentPayments'));
    }
}
