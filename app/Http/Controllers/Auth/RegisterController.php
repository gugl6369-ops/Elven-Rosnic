<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ContinueRegisterRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\Users\Auth\RegistrationService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;


class RegisterController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('auth/AuthPage');
    }

    public function store(RegisterRequest $request, RegistrationService $registration): RedirectResponse
    {
        $registration->register($request->validated());

        $request->session()->regenerate();

        return redirect('/register/continue');
    }

    public function complete(ContinueRegisterRequest $request, RegistrationService $registration): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $registration->saveProfile($user, $request->validated());

        return redirect('/');
    }
}
