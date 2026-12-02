<?php


namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest{
    public function authorize() : bool{
        return true;
    }

    /* Валидка */
    public function rules() : array{
        return [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:user,email'],
            'password' => [
                'required',
                'string',
                'min:8',
                'max:25',
                'confirmed',
                'regex:/^(?=.*[0-9])(?=.*[a-z])(?=.*[!#%*+\-\/=?_~.,@$])[0-9a-zA-Z!#%*+\-\/=?_~.,@$]+$/',
            ],
            'username' => [
                'required',
                'string',
                'min:3',
                'max:30',
                'unique:user,username',
                'regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9_-]+$/',
            ],
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'max:32'],
            'avatar' => ['nullable', 'file', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    /* Сообщения */
    public function messages() : array{
        return [
            /* Почта */
            'email.required' => 'Email is required.',
            'email.string' => 'Email must be a string.',
            'email.email' => 'Email is invalid.',
            'email.max' => 'Email must not be greater than 255 characters.',
            'email.unique' => 'Email already exists.',

            /* Пароль */
            'password.required' => 'Password is required.',
            'password.string' => 'Password must be a string.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.max' => 'Password must not be greater than 25 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.regex' => 'Password must contain a lowercase letter, a number, and a special character.',

            /* Никнейм */
            'username.required' => 'Username is required.',
            'username.string' => 'Username must be a string.',
            'username.min' => 'Username must be at least 3 characters.',
            'username.max' => 'Username must not be greater than 30 characters.',
            'username.unique' => 'Username already exists.',
            'username.regex' => 'Username may contain only letters, numbers, underscores, and hyphens.',

            /* Имя */
            'name.string' => 'Name must be a string.',
            'name.max' => 'Name must not be greater than 255 characters.',

            /* Статус */
            'status.string' => 'Status must be a string.',
            'status.max' => 'Status must not be greater than 32 characters.',

            /* Аватар */
            'avatar.image' => 'Avatar must be an image.',
            'avatar.mimes' => 'Avatar must be a file of type: jpeg, png, jpg, gif, svg.',
            'avatar.max' => 'Avatar must not be greater than 2048 kilobytes.',
        ];
    }
}
