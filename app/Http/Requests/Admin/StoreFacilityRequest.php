<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFacilityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('facilities', 'name')->where(fn ($q) => $q->where('type', $this->input('type'))),
            ],
            'type' => ['required', Rule::in(['umum', 'kamar'])],
            'icon' => ['nullable', 'string', 'max:50'],
        ];
    }
}
