<?php

namespace App\Http\Requests\Dashboard\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'specialty_id' => ['sometimes', 'required', 'exists:specialties,id'],
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp']
        ];
    }
}
