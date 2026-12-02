<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\StoreApplicationRequest;
use App\Models\Room;
use App\Models\RoomApplication;
use App\Services\BookingPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function __construct(private readonly BookingPaymentService $bookingService)
    {
    }

    public function create(Room $room): View
    {
        $room->load(['kos.owner', 'kos.facilities', 'facilities']);
        abort_unless($room->isAvailable() && $room->kos->is_active, 404);

        return view('penyewa.bookings.create', compact('room'));
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $room = Room::with('kos')->findOrFail($data['room_id']);

        if (! $room->kos->is_active) {
            return back()->with('error', 'Pendaftaran kamar sedang ditutup.');
        }

        $this->bookingService->createApplication($request->user(), $room, $data);

        return redirect()->route('penyewa.rentals.index')
            ->with('status', 'Pendaftaran kamar berhasil dikirim. Menunggu persetujuan Admin DestiKost.');
    }

    public function cancel(RoomApplication $application): RedirectResponse
    {
        Gate::authorize('viewByTenant', $application);

        $this->bookingService->cancelApplication($application);

        return back()->with('status', 'Pendaftaran kamar berhasil dibatalkan.');
    }
}
