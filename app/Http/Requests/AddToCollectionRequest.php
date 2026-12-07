<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddToCollectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // POST /users/{user}/collection  -> media_id wajib; PATCH -> hanya status/rating
        $mediaRule = $this->isMethod('POST') ? ['required', 'integer', 'exists:media,id'] : ['prohibited'];

        return [
            'media_id' => $mediaRule,
            'status' => ['sometimes', Rule::in(['planned', 'watching', 'completed'])],
            'rating' => ['nullable', 'integer', 'between:1,10'],
        ];
    }

    public function messages(): array
    {
        return [
            'media_id.required' => 'media_id wajib diisi',
            'media_id.exists' => 'Media dengan id tersebut tidak ditemukan',
            'status.in' => 'Status harus salah satu dari: planned, watching, completed',
            'rating.between' => 'Rating pribadi harus antara 1 dan 10',
        ];
    }
}
