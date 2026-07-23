<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SecretRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required', 'string', 'max:5000'],
            'expires_at' => ['nullable', 'date'],
        ];
    }

    public function authorize(): true
    {
        return true;
    }
}
