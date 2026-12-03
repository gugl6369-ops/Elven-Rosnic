<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ContinueRegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:32'],
            'avatar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name must not be greater than 255 characters.',
            'status.string' => 'Status must be a string.',
            'status.max' => 'Status must not be greater than 32 characters.',
            'avatar.file' => 'Avatar must be a file.',
            'avatar.mimes' => 'Avatar must be a file of type: jpeg, png, jpg, gif, svg.',
            'avatar.max' => 'Avatar must not be greater than 2048 kilobytes.',
        ];
    }
}
