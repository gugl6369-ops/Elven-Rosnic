<?php


namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Services\Users\PoleService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller{

    public static function inertiaUserFields(): Response
    {
        return Inertia::render('account/AccountPage');
    }

    public function show(Request $request, PoleService $poles): Response
    {
        $user = $request->user();
        $field = $poles->forUser($user);

        return Inertia::render('account/AccountPage', [
            'user' => [
                'id' => $user->id,
                'pole_id' => $field['pole']['id'],
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'avatar' => $user->avatar,
                'status' => $user->status,
                'tiktok' => $user->tiktok,
                'vk' => $user->vk,
                'telegram' => $user->telegram,
                'comments' => $user->comments()->count(),
            ],
            'pole' => $field['pole'],
            'favoritePlants' => $field['favoritePlants'],
        ]);
    }



}
