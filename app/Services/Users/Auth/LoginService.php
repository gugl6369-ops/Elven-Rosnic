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
        ]);

        if (! $authenticated) {
            throw ValidationException::withMessages([
                'login' => 'These credentials do not match our records.',
            ]);
        }
    }
}
