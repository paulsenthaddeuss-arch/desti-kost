<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRoomRequest;
use App\Http\Requests\Admin\UpdateRoomRequest;
use App\Models\Facility;
use App\Models\Kos;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $kos = Kos::first();
        $query = Room::with('facilities')->orderBy('room_number');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search): void {
                $q->where('room_number', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%");
            });
        }

        $rooms = $query->paginate(12)->withQueryString();

        return view('admin.rooms.index', compact('kos', 'rooms'));
    }

    public function create(): View
    {
        $facilities = Facility::where('type', 'kamar')->orderBy('name')->get();

        return view('admin.rooms.create', compact('facilities'));
    }

    public function store(StoreRoomRequest $request): RedirectResponse
    {
        $kos = Kos::firstOrFail();
        $data = $request->validated();

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('rooms', 'public')
            : null;

        $room = Room::create([
            'kos_id' => $kos->id,
            'room_number' => $data['room_number'],
            'type' => $data['type'],
            'price' => $data['price'],
            'status' => $data['status'],
            'description' => $data['description'] ?? null,
            'photo' => $photoPath,
        ]);

        $room->facilities()->sync($data['facilities'] ?? []);

        return redirect()->route('admin.rooms.index')
            ->with('status', "Kamar {$room->room_number} berhasil ditambahkan.");
    }

    public function edit(Room $room): View
    {
        $facilities = Facility::where('type', 'kamar')->orderBy('name')->get();
        $selectedFacilities = $room->facilities()->pluck('facilities.id')->all();

        return view('admin.rooms.edit', compact('room', 'facilities', 'selectedFacilities'));
    }

    public function update(UpdateRoomRequest $request, Room $room): RedirectResponse
    {
        $data = $request->validated();

        $photoPath = $room->photo;
        if ($request->hasFile('photo')) {
            if ($room->photo) {
                Storage::disk('public')->delete($room->photo);
            }
            $photoPath = $request->file('photo')->store('rooms', 'public');
        }

        $room->update([
            'room_number' => $data['room_number'],
            'type' => $data['type'],
            'price' => $data['price'],
            'status' => $data['status'],
            'description' => $data['description'] ?? null,
            'photo' => $photoPath,
        ]);

        $room->facilities()->sync($data['facilities'] ?? []);

        return redirect()->route('admin.rooms.index')
            ->with('status', "Kamar {$room->room_number} berhasil diperbarui.");
    }

    public function destroy(Room $room): RedirectResponse
    {
        if ($room->photo) {
            Storage::disk('public')->delete($room->photo);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')
            ->with('status', 'Kamar berhasil dihapus.');
    }
}
