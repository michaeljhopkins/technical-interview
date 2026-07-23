<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SecretRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'message' => ['required', 'text'],
            'uri' => ['required', 'unique:secrets,uri'],
        ];
    }

    public function authorize(): true
    {
        return true;
    }
}
