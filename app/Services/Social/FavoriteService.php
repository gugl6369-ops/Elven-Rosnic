<?php

namespace App\Services\Social;

use App\Models\Favorite;
use App\Models\Plant;
use App\Models\Recipe;
use App\Models\User;

class FavoriteService{

    /**
     * @return array{plant: list<array<string, mixed>>, recipe: list<array<string, mixed>>}
     */
    public function show(User $user): array
    {
        return [
            'plant' => $this->plants($user),
            'recipe' => $this->recipes($user),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function plants(User $user): array
    {
        $favorites = Favorite::query()
            ->where('user_id', $user->id)
            ->whereNotNull('plant_id')
            ->get(['plant_id', 'created_at']);

        $plants = Plant::query()
            ->whereIn('id', $favorites->pluck('plant_id'))
            ->with('genus:id,name,subname')
            ->withCount('favorites')
            ->get()
            ->keyBy('id');

        return $favorites
            ->map(function (Favorite $favorite) use ($plants) {
                $plant = $plants->get($favorite->plant_id);

                if (! $plant) {
                    return null;
                }

                return [
                    'id' => $plant->id,
                    'genus_id' => $plant->genus_id,
                    'name' => $plant->name,
                    'image_url' => $plant->image_url,
                    'height' => $plant->height,
                    'watering_frequency' => $plant->watering_frequency,
                    'sunlight' => $plant->sunlight,
                    'temp_min' => $plant->temp_min,
                    'temp_max' => $plant->temp_max,
                    'collection' => $plant->collection,
                    'drying' => $plant->drying,
                    'genus' => $plant->genus ? [
                        'id' => $plant->genus->id,
                        'name' => $plant->genus->name,
                        'subname' => $plant->genus->subname,
                    ] : null,
                    'favorites_count' => (int) $plant->favorites_count,
                    'is_favorite' => true,
                    'added_at' => $favorite->created_at?->toIso8601String(),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function recipes(User $user): array
    {
        $favorites = Favorite::query()
            ->where('user_id', $user->id)
            ->whereNotNull('recipe_id')
            ->get(['recipe_id', 'created_at']);

        $recipes = Recipe::query()
            ->whereIn('id', $favorites->pluck('recipe_id'))
            ->withCount('favorites')
            ->get()
            ->keyBy('id');

        return $favorites
            ->map(function (Favorite $favorite) use ($recipes) {
                $recipe = $recipes->get($favorite->recipe_id);

                if (! $recipe) {
                    return null;
                }

                return [
                    'id' => $recipe->id,
                    'name' => $recipe->name,
                    'additional' => $recipe->additional,
                    'image_url' => $recipe->image_url ?? null,
                    'favorites_count' => (int) $recipe->favorites_count,
                    'is_favorite' => true,
                    'added_at' => $favorite->created_at?->toIso8601String(),
                ];
            })
            ->filter()
            ->values()
            ->all();
    }


    public function add(User $user, ?Plant $plant, ?Recipe $recipe) : void {

        if ($plant !== null) {
            Favorite::query()->firstOrCreate([
                'user_id' => $user->id,
                'plant_id' => $plant->id,
                'recipe_id' => null,
            ]);

            return;
        }

        if ($recipe !== null) {
            Favorite::query()->firstOrCreate([
                'user_id' => $user->id,
                'recipe_id' => $recipe->id,
                'plant_id' => null,
            ]);
        }

    }

    public function remove(User $user, ?Plant $plant, ?Recipe $recipe) : void {

        if ($plant !== null) {
            Favorite::query()
                ->where('user_id', $user->id)
                ->where('plant_id', $plant->id)
                ->delete();

            return;
        }

        if ($recipe !== null) {
            Favorite::query()
                ->where('user_id', $user->id)
                ->where('recipe_id', $recipe->id)
                ->delete();
        }

    }

}
