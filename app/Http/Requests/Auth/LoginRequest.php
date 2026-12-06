<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest{

    public function authorize() : bool {
        return true;
    }

    public function rules() : array {
        return [
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'max:25'],
            'remember' => ['sometimes', 'boolean'],
        ];
    }
    public function messages() : array {
        return [
            'login.required' => 'Введите логин.',
            'login.string' => 'Логин должен быть строкой.',
            'login.max' => 'Логин не должен превышать 255 символов.',
            'password.required' => 'Введите пароль.',
            'password.string' => 'Пароль должен быть строкой.',
            'password.max' => 'Пароль не должен превышать 25 символов.',
            'remember.boolean' => 'Некорректное значение для запоминания входа.',
        ];
    }
}
