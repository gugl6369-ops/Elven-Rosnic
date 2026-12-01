<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest{

    public function authorize() : bool {
        return true;
    }

    public function rules() : array {
        return [
            'login' => 'required|string|max:255',
            'password' => 'required|string|max:25'
        ];
    }
    public function messages() : array {
        return [
            'login.required' => 'Login: required field.',
            'login.string' => 'Login: must be of type string',
            'password.required' => 'Password: required field.',
            'password.string' => 'Password: must be of type string.',
        ];
    }
}
