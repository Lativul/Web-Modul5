<?php

namespace App\Http\Requests;

use App\Models\Media;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // POST: semua field wajib. PATCH/PUT: boleh sebagian saja (sometimes).
        $presence = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'title' => [
                $presence, 'string', 'max:255',
                // judul tidak boleh duplikat, kecuali milik media yang sedang diubah
                Rule::unique('media', 'title')->ignore($this->route('media')),
            ],
            'type' => [$presence, Rule::in(Media::TYPES)],
            'genre' => [$presence, 'string', 'max:100'],
            'release_year' => [$presence, 'integer', 'between:1900,' . (date('Y') + 1)],
            'rating' => ['sometimes', 'numeric', 'between:0,10'],
            'synopsis' => ['nullable', 'string'],
            // Upload thumbnail: harus gambar, format dibatasi, maksimal 2 MB (max dalam KB)
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique' => 'Judul media sudah terdaftar',
            'type.required' => 'Jenis media wajib diisi',
            'type.in' => 'Jenis media harus salah satu dari: anime, drama, manga, light_novel',
            'genre.required' => 'Genre wajib diisi',
            'release_year.required' => 'Tahun rilis wajib diisi',
            'release_year.integer' => 'Tahun rilis harus berupa angka',
            'rating.between' => 'Rating harus antara 0 dan 10',
            'thumbnail.image' => 'Thumbnail harus berupa gambar',
            'thumbnail.mimes' => 'Format thumbnail harus jpg, jpeg, png, atau webp',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB',
            'thumbnail.uploaded' => 'Thumbnail gagal diunggah (ukuran file terlalu besar)',
        ];
    }
}
