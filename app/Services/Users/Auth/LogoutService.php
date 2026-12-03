<?php

namespace App\Services\Users\Auth;

use Illuminate\Support\Facades\Auth;

class LogoutService
{

    public function logout(): void
    {
        Auth::logout();
    }
}
