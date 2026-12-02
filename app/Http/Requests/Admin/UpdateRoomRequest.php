<?php

namespace App\Http\Requests\Admin;

use App\Models\Room;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoomRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $room = $this->route('room');

        return [
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms', 'room_number')
                    ->where(fn ($q) => $q->where('kos_id', $room->kos_id))
                    ->ignore($room->id),
            ],
            'type' => ['required', 'string', 'max:100'],
            'price' => ['required', 'numeric', 'min:10000'],
            'status' => ['required', Rule::in([Room::STATUS_TERSEDIA, Room::STATUS_TERISI, Room::STATUS_MAINTENANCE])],
            'description' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
        ];
    }
}
