<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:60'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'body.required' => 'Isi berita wajib diisi.',
            'image.image' => 'Berkas gambar berita harus berupa gambar.',
            'image.mimes' => 'Format gambar hanya boleh jpg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}
