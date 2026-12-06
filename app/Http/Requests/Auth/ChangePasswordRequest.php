<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class ChangePasswordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'old_password' => ['required', 'string', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:25',
                'confirmed',
                'different:old_password',
                'regex:/^(?=.*[0-9])(?=.*[a-z])(?=.*[!#%*+\-\/?=_~.,@$])[0-9a-zA-Z!#%*+\-\/?=_~.,@$]+$/',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'old_password.required' => 'Введите старый пароль.',
            'old_password.string' => 'Старый пароль должен быть строкой.',
            'old_password.current_password' => 'Старый пароль указан неверно.',
            'password.required' => 'Введите новый пароль.',
            'password.string' => 'Новый пароль должен быть строкой.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.max' => 'Пароль должен содержать не более 25 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.different' => 'Новый пароль должен отличаться от текущего.',
            'password.regex' => 'Добавьте в пароль строчную латинскую букву, цифру и специальный символ.',
        ];
    }
}
