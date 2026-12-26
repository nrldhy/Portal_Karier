<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'company' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', Rule::in(['Penuh Waktu', 'Magang', 'Paruh Waktu', 'Kontrak'])],
            'description' => ['required', 'string'],
            'apply_url' => ['nullable', 'url', 'max:255'],
            'deadline' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Posisi lowongan wajib diisi.',
            'company.required' => 'Nama perusahaan wajib diisi.',
            'location.required' => 'Lokasi penempatan wajib diisi.',
            'type.required' => 'Jenis kerja wajib dipilih.',
            'type.in' => 'Jenis kerja tidak valid.',
            'description.required' => 'Deskripsi pekerjaan wajib diisi.',
            'apply_url.url' => 'Tautan lamaran harus berupa URL yang valid.',
            'deadline.date' => 'Format tanggal batas lamaran tidak valid.',
        ];
    }
}
