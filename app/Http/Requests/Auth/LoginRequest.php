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
            /* Логин */
            'login.required' => 'Login: required field.',
            'login.string' => 'Login: must be of type string',
            'login.max' => 'Login must not be greater than 255 characters.',

            /* Пароль */
            'password.required' => 'Password: required field.',
            'password.string' => 'Password: must be of type string.',
            'password.max' => 'Password must not be greater than 25 characters.',
        ];
    }
}
