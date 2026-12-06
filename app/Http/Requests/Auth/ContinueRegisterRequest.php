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
            'name.string' => 'Имя должно быть строкой.',
            'name.max' => 'Имя не должно превышать 255 символов.',
            'status.string' => 'Статус должен быть строкой.',
            'status.max' => 'Статус не должен превышать 32 символа.',
            'avatar.file' => 'Загрузите файл аватара.',
            'avatar.mimes' => 'Аватар должен быть в формате JPEG, PNG, JPG, GIF или SVG.',
            'avatar.max' => 'Размер аватара не должен превышать 2 МБ.',
        ];
    }
}
