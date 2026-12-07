<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool { return $this->user() !== null; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9_-]+$/', Rule::unique('user', 'username')->ignore($this->user()->id)],
            'status' => ['nullable', 'string', 'max:32'],
            'avatar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'tiktok' => ['nullable', 'string', 'max:255'],
            'vk' => ['nullable', 'string', 'max:255'],
            'telegram' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите имя.',
            'name.string' => 'Имя должно быть строкой.',
            'name.max' => 'Имя не должно превышать 255 символов.',
            'username.required' => 'Введите имя пользователя.',
            'username.min' => 'Имя пользователя должно содержать не менее 3 символов.',
            'username.max' => 'Имя пользователя не должно превышать 30 символов.',
            'username.regex' => 'Имя пользователя может содержать латинские буквы, цифры, подчёркивания и дефисы.',
            'username.unique' => 'Это имя пользователя уже занято.',
            'status.max' => 'Статус не должен превышать 32 символа.',
            'avatar.file' => 'Загрузите файл аватара.',
            'avatar.mimes' => 'Аватар должен быть в формате JPEG, PNG, JPG, GIF или WebP.',
            'avatar.max' => 'Размер аватара не должен превышать 2 МБ.',
            'tiktok.max' => 'Ссылка TikTok не должна превышать 255 символов.',
            'vk.max' => 'Ссылка ВКонтакте не должна превышать 255 символов.',
            'telegram.max' => 'Ссылка Telegram не должна превышать 255 символов.',
        ];
    }
}
