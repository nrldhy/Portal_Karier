<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'badge_label' => ['nullable', 'string', 'max:60'],
            'badge_variant' => ['required', 'string', Rule::in(['primary', 'success', 'warning', 'accent'])],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'badge_variant.in' => 'Warna lencana tidak valid.',
            'body.required' => 'Isi pengumuman wajib diisi.',
            'published_at.date' => 'Format tanggal terbit tidak valid.',
        ];
    }
}
