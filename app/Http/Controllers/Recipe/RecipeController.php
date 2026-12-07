<?php

namespace App\Http\Controllers\Recipe;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use App\Services\Recipes\RecipeService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RecipeController extends Controller
{
    public function show(Request $request, Recipe $recipe, RecipeService $service)
    {
        $sort = $request->query('comment_sort', 'newest');
        $sort = in_array($sort, ['newest', 'oldest'], true) ? $sort : 'newest';

        return Inertia::render('recipe/RecipePage', $service->view($recipe, $request->user(), $sort));
    }
}
