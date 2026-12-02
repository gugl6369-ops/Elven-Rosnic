<?php

namespace App\Http\Controllers\Social;


use App\Http\Controllers\Controller;
use App\Models\Plant;
use App\Models\Recipe;
use App\Services\Social\FavoriteService;
use http\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use function Sodium\add;

class FavoriteController extends Controller{

    function showFavorite(Request $request, FavoriteService $favoriteService){
        $user = $request->user();

        return Inertia::render('account/FavoritePage', $favoriteService->show($user));
    }

    function addFavorite(Request $request, FavoriteService $favoriteService){
        $user = $request->user();
        if (!$user) {
            return redirect('/login');
        }

        $plantId = $request->input('plant_id');
        $recipeId = $request->input('recipe_id');

        if ($plantId) {
            $favoriteService->add($user, Plant::query()->findOrFail($plantId), null);
        } elseif ($recipeId) {
            $favoriteService->add($user, null, Recipe::query()->findOrFail($recipeId));
        }

        return $this->showFavorite($request, $favoriteService);
    }

    function deleteFavorite(Request $request, FavoriteService $favoriteService){
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }
        $plantId = $request->input('plant_id');
        $recipeId = $request->input('recipe_id');

        if ($plantId) {
            $favoriteService->remove($user, Plant::query()->findOrFail($plantId), null);
        } elseif ($recipeId) {
            $favoriteService->remove($user, null, Recipe::query()->findOrFail($recipeId));
        }

        return $this->showFavorite($request, $favoriteService);
    }

}
