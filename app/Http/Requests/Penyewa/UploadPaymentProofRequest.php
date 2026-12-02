<?php

namespace App\Http\Requests\Penyewa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadPaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPenyewa() ?? false;
    }

    public function rules(): array
    {
        return [
            'payment_method' => ['required', Rule::in(['transfer_bank', 'qris', 'e_wallet'])],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
