<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;

$path_page = "../resources/js/pages";



use Inertia\Inertia;

Route::get('/', fn () => Inertia::render('HomePage'));

Route::middleware('guest')->group(function () {
    Route::get('/login', fn () => Inertia::render('auth/AuthPage', [
        'mode' => 'login',
    ]));
    Route::post('/login', [LoginController::class, 'store']);
    Route::get('/register', fn () => Inertia::render('auth/AuthPage', [
        'mode' => 'register',
    ]));
    Route::post('/register', [RegisterController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/register/continue', fn () => Inertia::render('auth/AuthPage', [
        'mode' => 'continue',
    ]));
    Route::post('/register/continue', [RegisterController::class, 'complete']);

    Route::post('/logout', [LogoutController::class, 'logout']);
});
