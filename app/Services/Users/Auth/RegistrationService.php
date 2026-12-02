<?php

namespace App\Services\Users\Auth;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;

class RegistrationService
{
    public function register(array $validated): void
    {
        $user = User::create([
            'email' => $validated['email'],
            'username' => $validated['username'],
            'password' => $validated['password']
        ]);

        Auth::login($user);
    }

    public function saveProfile(User $user, array $validated): void
    {
        $user->name = $validated['name'] ?? '';

        $status = $validated['status'] ?? null;
        $user->status = $status === '' ? null : $status;

        $avatar = $validated['avatar'] ?? null;

        if ($avatar instanceof UploadedFile) {
            $path = $avatar->store('avatars', 'public');
            $user->avatar = '/storage/'.$path;
        }

        $user->save();
    }
}
