<?php

namespace App\Http\Requests\Dashboard\User;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'unique:users,email,' . $this->user->id],
            'phone' => ['sometimes', 'required', 'string', 'unique:users,phone,' . $this->user->id],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['sometimes', 'required', 'in:user,admin'],
            'image' => ['sometimes', 'image', 'mimes:jpg,jpeg,png,webp']
        ];
    }
}
