<?php

namespace App\Http\Requests\Dashboard\Hospital;

use Illuminate\Foundation\Http\FormRequest;

class StoreHospitalRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'bio' => ['nullable', 'string'],
            'builder_year' => ['required', 'integer'],
            'beds' => ['required', 'integer'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp']
        ];
    }
}
