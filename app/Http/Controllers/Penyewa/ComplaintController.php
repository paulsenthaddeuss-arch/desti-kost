<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\Rental;
use Illuminate\Http\RedirectResponse;

class ComplaintController extends Controller
{
    public function store(StoreComplaintRequest $request, Rental $rental): RedirectResponse
    {
        abort_unless($rental->user_id === $request->user()->id, 403);

        if ($rental->status !== Rental::STATUS_ACTIVE) {
            return back()->with('error', 'Keluhan hanya dapat diajukan pada kontrak sewa yang aktif.');
        }

        $data = $request->validated();

        Complaint::create([
            'user_id' => $request->user()->id,
            'rental_id' => $rental->id,
            'room_id' => $rental->room_id,
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => Complaint::STATUS_OPEN,
        ]);

        return back()->with('status', 'Laporan keluhan berhasil dikirim ke pemilik kos.');
    }
}
