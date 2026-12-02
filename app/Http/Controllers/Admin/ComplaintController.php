<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateComplaintRequest;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        $complaints = Complaint::with(['user', 'room', 'rental'])
            ->latest()
            ->paginate(12);

        return view('admin.complaints.index', compact('complaints'));
    }

    public function update(UpdateComplaintRequest $request, Complaint $complaint): RedirectResponse
    {
        $data = $request->validated();

        $complaint->update([
            'status' => $data['status'],
            'resolution_notes' => $data['resolution_notes'] ?? $complaint->resolution_notes,
            'resolved_at' => $data['status'] === Complaint::STATUS_RESOLVED ? now() : null,
        ]);

        return back()->with('status', 'Status keluhan berhasil diperbarui.');
    }
}
