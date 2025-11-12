<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWebhookMessageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_number' => ['required','string'],
            'message' => ['required','string'],
            'meta' => ['nullable','array'],
            'meta.raw' => ['nullable','array'],
        ];
    }
}
