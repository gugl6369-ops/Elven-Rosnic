<?php

namespace App\Http\Controllers\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Services\Users\Auth\ChangePasswordService;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    public function update(ChangePasswordRequest $request, ChangePasswordService $passwords): RedirectResponse
    {
        $passwords->change($request->user(), $request->validated('password'));

        return to_route('settings');
    }
}
