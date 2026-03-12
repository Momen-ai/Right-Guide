<?php

namespace App\Http\Requests\Dashboard\Post;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'excerpt' => ['sometimes', 'required', 'string'],
            'body' => ['sometimes', 'required', 'string'],
            'specialty_id' => ['nullable', 'exists:specialties,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp']
        ];
    }
}
