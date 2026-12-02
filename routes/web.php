<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Social\FavoriteController;
use App\Http\Controllers\Users\AccountController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;

$path_page = "../resources/js/pages";



use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index']);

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
    Route::get('/favorites', [FavoriteController::class, 'showFavorite'])
        ->name('favorites');
    Route::post('/favorites', [FavoriteController::class, 'addFavorite'])
        ->name('favorites');
    Route::delete('/favorites', [FavoriteController::class, 'deleteFavorite'])
        ->name('favorites');

    Route::get('/account', [AccountController::class, 'show'])
        ->name('account');

    Route::get('/register/continue', fn () => Inertia::render('auth/AuthPage', [
        'mode' => 'continue',
    ]));
    Route::post('/register/continue', [RegisterController::class, 'complete']);

    Route::post('/logout', [LogoutController::class, 'logout']);
});
Route::middleware('admin')->group(function () {

});
