<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateKosProfileRequest;
use App\Models\Facility;
use App\Models\Kos;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class KosProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $kos = Kos::firstOrCreate(
            [],
            [
                'owner_id' => $request->user()->id,
                'name' => 'DestiKost',
                'slug' => 'destikost',
                'address' => 'Jl. Melati Raya No. 10',
                'city' => 'Jakarta Selatan',
                'description' => 'Hunian kos nyaman, aman, dan strategis.',
                'gender_type' => 'campur',
                'is_active' => true,
            ]
        );

        $facilities = Facility::where('type', 'umum')->orderBy('name')->get();
        $selectedFacilities = $kos->facilities()->pluck('facilities.id')->all();

        return view('admin.kos-profile.edit', compact('kos', 'facilities', 'selectedFacilities'));
    }

    public function update(UpdateKosProfileRequest $request): RedirectResponse
    {
        $kos = Kos::firstOrFail();
        $data = $request->validated();

        $photoPath = $kos->photo;
        if ($request->hasFile('photo')) {
            if ($kos->photo) {
                Storage::disk('public')->delete($kos->photo);
            }
            $photoPath = $request->file('photo')->store('kos', 'public');
        }

        $kos->update([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']) ?: 'destikost',
            'address' => $data['address'],
            'city' => $data['city'],
            'description' => $data['description'] ?? null,
            'gender_type' => $data['gender_type'],
            'photo' => $photoPath,
        ]);

        $kos->facilities()->sync($data['facilities'] ?? []);

        return redirect()->route('admin.kos-profile.edit')
            ->with('status', 'Profil DestiKost berhasil diperbarui.');
    }
}
