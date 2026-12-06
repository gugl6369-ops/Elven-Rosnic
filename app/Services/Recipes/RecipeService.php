<?php

namespace App\Services\Recipes;

use App\Models\Recipe;
use App\Models\Plant;

class RecipeService
{
    public function all()
    {
        return Recipe::query()->with('plants:id,name')->orderBy('id', 'desc')->get([
            'id', 'name', 'additional', 'description', 'advice', 'recipe', 'healthy',
        ]);
    }

    public function plants()
    {
        return Plant::query()->orderBy('name')->get(['id', 'name']);
    }

    public function create(array $data): Recipe
    {
        $plantIds = $data['plant_ids'] ?? [];
        unset($data['plant_ids']);
        $recipe = Recipe::query()->create($data);
        $recipe->plants()->sync($plantIds);
        return $recipe;
    }

    public function update(Recipe $recipe, array $data): Recipe
    {
        $plantIds = $data['plant_ids'] ?? [];
        unset($data['plant_ids']);
        $recipe->update($data);
        $recipe->plants()->sync($plantIds);
        return $recipe;
    }

    public function delete(Recipe $recipe): void
    {
        $recipe->delete();
    }
}
