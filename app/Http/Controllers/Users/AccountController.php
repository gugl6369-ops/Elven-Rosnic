<?php


namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ContinueRegisterRequest;
use App\Models\Pole;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller{

    public static function inertiaUserFields(): Response
    {
        return Inertia::render('account/AccountPage');
    }

    public function show(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('account/AccountPage', [
            'user' =>[
                'pole_id' => Pole::query($user->pole_id),
                'name' => $user->name,
                'username' => $user->username,
                'avatar' => $user->avatar,
                'status' => $user->status,
                'tiktok' => $user->tiktok,
                'telegram' => $user->telegram,
                'comments' => $user->comments()->count(),
            ],
            'pole' => Pole::query($user->pole_id),
        ]);
    }



}
