<?php

namespace App\Services\Users\Auth;

use App\Models\User;

class ChangePasswordService
{
    public function change(User $user, string $password): void
    {
        $user->password = $password;
        $user->save();
    }
}
