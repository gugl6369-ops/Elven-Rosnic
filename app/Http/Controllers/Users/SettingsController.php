<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    public function show(Request $request): Response
    {
        return Inertia::render('account/SettingsPage', [
            'user' => $request->user()->only(['name', 'username', 'status', 'avatar', 'tiktok', 'vk', 'telegram']),
        ]);
    }
}
