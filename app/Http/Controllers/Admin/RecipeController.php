<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Recipe\SaveRequest;
use App\Http\Requests\Recipe\UpdateRequest;
use App\Models\Recipe;
use App\Services\Recipes\RecipeService;
use App\Services\Plants\PlantService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class RecipeController extends Controller
{
    public function index(RecipeService $service, PlantService $plantService)
    {
        return Inertia::render('admin/RecipesPage', [
            'recipes' => $service->all(),
            'plants' => $service->plants(),
            'tags' => $plantService->getTag(),
        ]);
    }

    public function store(SaveRequest $request, RecipeService $service): RedirectResponse
    {
        $service->create($request->validated());
        return back()->with('success', 'Рецепт создан.');
    }

    public function update(UpdateRequest $request, Recipe $recipe, RecipeService $service): RedirectResponse
    {
        $service->update($recipe, $request->validated());
        return back()->with('success', 'Рецепт обновлён.');
    }

    public function delete(Recipe $recipe, RecipeService $service): RedirectResponse
    {
        $service->delete($recipe);
        return back()->with('success', 'Рецепт удалён.');
    }
}
