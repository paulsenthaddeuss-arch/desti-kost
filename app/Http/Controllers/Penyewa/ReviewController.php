<?php

namespace App\Http\Controllers\Penyewa;

use App\Http\Controllers\Controller;
use App\Http\Requests\Penyewa\StoreReviewRequest;
use App\Models\Rental;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Rental $rental): RedirectResponse
    {
        Gate::authorize('view', $rental);

        if ($rental->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($rental->status !== Rental::STATUS_COMPLETED) {
            return back()->with('error', 'Review hanya dapat diberikan setelah kontrak sewa selesai.');
        }

        if ($rental->review()->exists()) {
            return back()->with('error', 'Anda sudah memberikan review untuk kontrak ini.');
        }

        $data = $request->validated();

        Review::create([
            'user_id' => $request->user()->id,
            'kos_id' => $rental->room->kos_id,
            'rental_id' => $rental->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return back()->with('status', 'Terima kasih! Review dan rating Anda telah disimpan.');
    }
}
