<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'greeting_subtitle' => ['required', 'string', 'max:255'],
            'greeting_title' => ['required', 'string', 'max:255'],
            'greeting_body' => ['required', 'string'],
            'greeting_author' => ['required', 'string', 'max:255'],
            'greeting_role' => ['required', 'string', 'max:255'],
            'greeting_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vision_text' => ['required', 'string'],
            'mission_text' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'greeting_subtitle.required' => 'Subjudul sambutan wajib diisi.',
            'greeting_title.required' => 'Judul sambutan wajib diisi.',
            'greeting_body.required' => 'Isi sambutan wajib diisi.',
            'greeting_author.required' => 'Nama pimpinan wajib diisi.',
            'greeting_role.required' => 'Jabatan pimpinan wajib diisi.',
            'greeting_photo.image' => 'Berkas foto pimpinan harus berupa gambar.',
            'greeting_photo.mimes' => 'Format foto hanya boleh jpg, png, atau webp.',
            'greeting_photo.max' => 'Ukuran foto maksimal 2 MB.',
            'vision_text.required' => 'Teks visi wajib diisi.',
            'mission_text.required' => 'Daftar misi wajib diisi.',
        ];
    }
}
