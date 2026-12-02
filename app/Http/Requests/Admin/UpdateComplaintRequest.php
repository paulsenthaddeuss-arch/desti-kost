<?php

namespace App\Http\Requests\Admin;

use App\Models\Complaint;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([Complaint::STATUS_OPEN, Complaint::STATUS_IN_PROGRESS, Complaint::STATUS_RESOLVED])],
            'resolution_notes' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
