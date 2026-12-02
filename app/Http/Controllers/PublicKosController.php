<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\Kos;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicKosController extends Controller
{
    public function index(Request $request): View
    {
        $kos = Kos::with(['owner', 'facilities', 'reviews.user'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->first();

        $query = Room::with('facilities')
            ->when($kos, fn ($q) => $q->where('kos_id', $kos->id));

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search): void {
                $q->where('room_number', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('room_type')) {
            $query->where('type', $request->string('room_type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('facility_id')) {
            $facilityId = (int) $request->input('facility_id');
            $query->whereHas('facilities', fn ($q) => $q->where('facilities.id', $facilityId));
        }

        $rooms = $query
            ->orderByRaw("CASE WHEN status = 'tersedia' THEN 0 WHEN status = 'terisi' THEN 1 ELSE 2 END")
            ->orderBy('room_number')
            ->paginate(9)
            ->withQueryString();

        $roomTypes = Room::distinct()->orderBy('type')->pluck('type');
        $roomFacilities = Facility::where('type', 'kamar')->orderBy('name')->get();
        $availableCount = Room::where('status', Room::STATUS_TERSEDIA)->count();
        $totalRoomsCount = Room::count();

        return view('public.index', compact(
            'kos',
            'rooms',
            'roomTypes',
            'roomFacilities',
            'availableCount',
            'totalRoomsCount'
        ));
    }

    public function showRoom(Room $room): View
    {
        $room->load(['kos.owner', 'kos.facilities', 'facilities', 'kos.reviews.user']);

        return view('public.room', compact('room'));
    }
}
