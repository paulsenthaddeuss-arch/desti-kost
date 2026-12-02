<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectApplicationRequest;
use App\Models\RoomApplication;
use App\Services\BookingPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingPaymentService $bookingService)
    {
    }

    public function index(Request $request): View
    {
        $query = RoomApplication::with(['user', 'room', 'payment', 'rental']);

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        $applications = $query->latest('application_date')->paginate(12)->withQueryString();

        return view('admin.bookings.index', compact('applications'));
    }

    public function approve(Request $request, RoomApplication $application): RedirectResponse
    {
        $this->bookingService->approveApplication($application, $request->user());

        return back()->with('status', 'Pendaftaran kamar disetujui dan tagihan invoice telah diterbitkan.');
    }

    public function reject(RejectApplicationRequest $request, RoomApplication $application): RedirectResponse
    {
        $this->bookingService->rejectApplication(
            $application,
            $request->user(),
            $request->validated('rejection_reason')
        );

        return back()->with('status', 'Pendaftaran kamar telah ditolak.');
    }

    public function cancel(RoomApplication $application): RedirectResponse
    {
        $this->bookingService->cancelApplication($application);

        return back()->with('status', 'Pendaftaran kamar telah dibatalkan.');
    }
}
