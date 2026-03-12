<?php

namespace App\Http\Requests\Dashboard\Hospital;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHospitalRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['sometimes', 'required', 'string', 'max:500'],
            'bio' => ['nullable', 'string'],
            'builder_year' => ['sometimes', 'required', 'integer'],
            'beds' => ['sometimes', 'required', 'integer'],
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp']
        ];
    }
}
