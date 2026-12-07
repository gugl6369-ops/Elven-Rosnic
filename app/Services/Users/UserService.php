<?php

namespace App\Services\Users;

use App\Models\User;


class UserService{

    public function store(){
        return User::query()
            ->orderBy('id')
            ->get(['id', 'name', 'username', 'email', 'is_admin', 'is_blocked']);

    }

    public function changeRole(int $user_id) {
        $user = User::query()->findOrFail($user_id);
        $user->is_admin = !$user->is_admin;
        $user->save();
        return $user->is_admin;
    }

    public function blocked(int $user_id) {
        $user = User::query()->findOrFail($user_id);
        $user->is_blocked = !$user->is_blocked;
        $user->save();
        return $user->is_blocked;
    }

}
