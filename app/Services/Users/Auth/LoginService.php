<?php

namespace App\Services\Users\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginService
{

    public function login(array $validated): void
    {
        $login = $validated['login'];
        $field = str_contains($login, '@') ? 'email' : 'username';

        $authenticated = Auth::attempt([
            $field => $login,
            'password' => $validated['password'],
            'is_blocked' => false,
        ]);

        if (! $authenticated) {
            throw ValidationException::withMessages([
                'login' => 'Неверный логин или пароль. Заблокированный аккаунт не может войти.',
            ]);
        }
    }
}
