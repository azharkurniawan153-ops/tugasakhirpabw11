<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUlasanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'rating'   => ['sometimes', 'required', 'integer', 'between:1,5'],
            'komentar' => ['sometimes', 'required', 'string', 'min:5', 'max:1000'],
        ];
    }
}
