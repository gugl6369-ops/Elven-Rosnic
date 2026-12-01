<?php

namespace App\Http\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use PhpParser\Node\Stmt\If_;

class RegistrationService{
    public Function Register (array $validated): void {

        $User = User::created([[
            ...$validated,
            'role_id' => false,
        ]]);

        Auth::login($User);
    }
}


