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
            'password' => ['required', 'string', 'min:8', 'max:25', 'confirmed', 'regex:/^(?=.*[0-9])(?=.*[a-z])(?=.*[!#%*+\-\/=?_~.,@$])[0-9a-zA-Z!#%*+\-\/=?_~.,@$]+$/',
            ],
            'username' => ['required', 'string', 'min:3', 'max:30', 'unique:user,username', 'regex:/^(?=.*[a-zA-Z])[a-zA-Z0-9_-]+$/',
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
            'email.required' => 'Введите адрес электронной почты.',
            'email.string' => 'Адрес электронной почты должен быть строкой.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'email.max' => 'Адрес электронной почты не должен превышать 255 символов.',
            'email.unique' => 'Пользователь с таким адресом электронной почты уже зарегистрирован.',

            /* Пароль */
            'password.required' => 'Введите пароль.',
            'password.string' => 'Пароль должен быть строкой.',
            'password.min' => 'Пароль должен содержать не менее 8 символов.',
            'password.max' => 'Пароль не должен превышать 25 символов.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.regex' => 'Пароль должен содержать строчную латинскую букву, цифру и специальный символ.',

            /* Никнейм */
            'username.required' => 'Введите имя пользователя.',
            'username.string' => 'Имя пользователя должно быть строкой.',
            'username.min' => 'Имя пользователя должно содержать не менее 3 символов.',
            'username.max' => 'Имя пользователя не должно превышать 30 символов.',
            'username.unique' => 'Это имя пользователя уже занято.',
            'username.regex' => 'Имя пользователя может содержать только латинские буквы, цифры, подчёркивания и дефисы.',

            /* Имя */
            'name.string' => 'Имя должно быть строкой.',
            'name.max' => 'Имя не должно превышать 255 символов.',

            /* Статус */
            'status.string' => 'Статус должен быть строкой.',
            'status.max' => 'Статус не должен превышать 32 символа.',

            /* Аватар */
            'avatar.file' => 'Загрузите файл аватара.',
            'avatar.image' => 'Аватар должен быть изображением.',
            'avatar.mimes' => 'Аватар должен быть в формате JPEG, PNG, JPG, GIF или SVG.',
            'avatar.max' => 'Размер аватара не должен превышать 2 МБ.',
        ];
    }
}
