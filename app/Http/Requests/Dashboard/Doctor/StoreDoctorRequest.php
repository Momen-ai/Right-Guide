<?php

namespace App\Http\Requests\Dashboard\Doctor;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
            'specialty_id' => ['required', 'exists:specialties,id'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp']
        ];
    }
}
