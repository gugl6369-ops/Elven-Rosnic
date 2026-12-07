<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Catalog\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Plant\PlantController;
use App\Http\Controllers\Recipe\RecipeController as PublicRecipeController;
use App\Http\Controllers\Admin\RecipeController;
use App\Http\Controllers\Admin\StoryController;
use App\Http\Controllers\Social\CommentController;
use App\Http\Controllers\Social\FavoriteController;
use App\Http\Controllers\Social\ReactionController;
use App\Http\Controllers\Users\AccountController;
use App\Http\Controllers\Users\PasswordController;
use App\Http\Controllers\Users\SettingsController;
use App\Http\Controllers\Users\UserController;
use App\Http\Controllers\Users\ProfileController;
use App\Http\Controllers\Users\PoleController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;

$path_page = "../resources/js/pages";


use Inertia\Inertia;

Route::get('/', [HomeController::class, 'index']);
Route::get('/plant/{plant}', [PlantController::class, 'show'])
    ->whereNumber('plant')
    ->name('plant.show');
Route::get('/recipe/{recipe}', [PublicRecipeController::class, 'show'])
    ->whereNumber('recipe')
    ->name('recipe.show');
Route::get('/catalog', [CatalogController::class, 'show'])
    ->name('catalog.index');
Route::post('/catalog', [CatalogController::class, 'search']);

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
        ->name('favorites.index');
    Route::post('/favorites', [FavoriteController::class, 'addFavorite'])
        ->name('favorites.store');
    Route::delete('/favorites', [FavoriteController::class, 'deleteFavorite'])
        ->name('favorites.destroy');

    Route::post('/comment', [CommentController::class, 'add'])
        ->name('comment.add');
    Route::delete('/comment', [CommentController::class, 'delete'])
        ->name('comment.delete');
    Route::post('/reaction', [ReactionController::class, 'add'])
        ->name('reaction.add');


    Route::get('/account', [AccountController::class, 'show'])
        ->name('account');
    Route::post('/account/pole', [PoleController::class, 'update'])
        ->name('account.pole.update');

    Route::get('/settings', [SettingsController::class, 'show'])
        ->name('settings');
    Route::put('/settings/profile', [ProfileController::class, 'update'])
        ->name('settings.profile');
    Route::put('/settings/password', [PasswordController::class, 'update'])
        ->name('settings.password');

    Route::get('/register/continue', fn () => Inertia::render('auth/AuthPage', [
        'mode' => 'continue',
    ]));
    Route::post('/register/continue', [RegisterController::class, 'complete']);

    Route::post('/logout', [LogoutController::class, 'logout']);
});


Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'panelView'])->name('admin.panel');

    Route::get('/admin/recipes', [RecipeController::class, 'index'])->name('admin.recipes.index');
    Route::post('/admin/recipes', [RecipeController::class, 'store'])->name('admin.recipes.store');
    Route::put('/admin/recipes/{recipe}', [RecipeController::class, 'update'])->whereNumber('recipe')->name('admin.recipes.update');
    Route::delete('/admin/recipes/{recipe}', [RecipeController::class, 'delete'])->whereNumber('recipe')->name('admin.recipes.delete');

    Route::post('/admin/stories', [StoryController::class, 'store'])->name('admin.stories.store');
    Route::put('/admin/stories/{story}', [StoryController::class, 'update'])->whereNumber('story')->name('admin.stories.update');
    Route::delete('/admin/stories/{story}', [StoryController::class, 'delete'])->whereNumber('story')->name('admin.stories.delete');

    Route::get('/admin/plants/create-options', [PlantController::class, 'createOptions'])
        ->name('admin.plants.create-options');

    Route::get('/admin/plants', [PlantController::class, 'index'])
        ->name('admin.plants.index');

    Route::post('/admin/plants', [PlantController::class, 'store'])
        ->name('admin.plants.store');

    Route::put('/admin/plants/{plant}', [PlantController::class, 'update'])
        ->whereNumber('plant')
        ->name('admin.plants.update');

    Route::delete('/admin/plants', [PlantController::class, 'delete'])
            ->name('admin.plants.delete');

    Route::get('/admin/users', [UserController::class, 'show'])
        ->name('admin.users');

    Route::post('/admin/users/{user_id}', [UserController::class, 'changeRoleUser'])
        ->name('admin.users.role');

    Route::post('/admin/users/{user_id}/block', [UserController::class, 'blockUser'])
        ->whereNumber('user_id')
        ->name('admin.users.block');

});
