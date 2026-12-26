<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StudyProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'degree' => ['required', 'string', 'max:20'],
            'faculty' => ['nullable', 'string', 'max:255'],
            'accreditation' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'degree.required' => 'Jenjang wajib diisi.',
            'description.required' => 'Deskripsi program studi wajib diisi.',
        ];
    }
}
