<?php

namespace App\Services;

use App\Models\Favorite;
use App\Models\Genus;
use App\Models\Plant;
use App\Models\Recipe;
use App\Models\Story;
use App\Models\User;

class HomeServices
{
    public function show(?User $user): array
    {
        return [
            'story' => $this->stories(),
            'recentFavorites' => $this->recentFavorites($user),
            'random' => [
                'plant' => $this->randomPlant($user),
                'recipe' => $this->randomRecipe($user),
            ],
            'plant' => [
                'recommendations' => $this->plants($user),
            ],
        ];
    }

    private function recentFavorites(?User $user): array
    {
        if (!$user) return [];

        return Favorite::query()
            ->where('user_id', $user->id)
            ->where(fn ($query) => $query->whereHas('plant')->orWhereHas('recipe'))
            ->with(['plant:id,genus_id,name,image_url', 'plant.genus:id,name', 'recipe:id,name,additional,image_url'])
            ->orderByDesc('created_at')
            ->limit(3)
            ->get()
            ->map(function (Favorite $favorite): ?array {
                if ($favorite->plant) {
                    return [
                        'type' => 'plant', 'id' => $favorite->plant->id,
                        'name' => $favorite->plant->genus?->name ?? $favorite->plant->name,
                        'subtitle' => $favorite->plant->name,
                        'image_url' => $favorite->plant->image_url,
                    ];
                }
                if ($favorite->recipe) {
                    return [
                        'type' => 'recipe', 'id' => $favorite->recipe->id,
                        'name' => $favorite->recipe->name,
                        'subtitle' => $favorite->recipe->additional,
                        'image_url' => $favorite->recipe->image_url,
                    ];
                }
                return null;
            })
            ->filter()
            ->values()
            ->all();
    }

    private function randomPlant(?User $user): ?array
    {
        $plant = $this->plantQuery($user)->reorder()->inRandomOrder()->first();

        return $plant ? $this->plantPayload($plant) : null;
    }

    private function randomRecipe(?User $user): ?array
    {
        $recipe = Recipe::query()
            ->select(['id', 'name', 'additional', 'image_url'])
            ->withCount('favorites')
            ->when($user, fn ($query) => $query->withExists([
                'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $user->id),
            ]))
            ->inRandomOrder()
            ->first();

        return $recipe?->toArray();
    }

    /**
     * @return array{data: list<array<string, mixed>>, current_page: int, last_page: int, per_page: int, total: int}
     */
    private function plants(?User $user): array
    {
        $page = Genus::query()->orderByDesc('id')->paginate(8);
        $plants = $this->plantQuery($user)
            ->whereIn('genus_id', $page->getCollection()->pluck('id'))
            ->get();

        return [
            'data' => $plants->map(fn (Plant $plant) => $this->plantPayload($plant))->values()->all(),
            'current_page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
        ];
    }

    private function plantQuery(?User $user)
    {
        $query = Plant::query()
            ->with('genus:id,name,subname')
            ->withCount('favorites')
            ->orderByDesc('id');

        if ($user) {
            $query->withExists([
                'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $user->id),
            ]);
        }

        return $query;
    }

    /**
     * @return array<string, mixed>
     */
    private function plantPayload(Plant $plant): array
    {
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
            'is_favorite' => (bool) ($plant->is_favorite ?? false),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function stories(): array
    {

        return Story::query()
            ->where('is_active', true)
            ->where('active_from', '<=', now())
            ->where('active_until', '>=', now())
            ->with('author:id,name,username,avatar')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Story $story) => [
                'id' => $story->id,
                'author_id' => $story->author_id,
                'media_url' => $story->media_url,
                'media_type' => $story->media_type,
                'caption' => $story->caption,
                'link_url' => $story->link_url,
                'active_from' => $story->active_from?->toIso8601String(),
                'active_until' => $story->active_until?->toIso8601String(),
                'is_active' => $story->is_active,
                'created_at' => $story->created_at?->toIso8601String(),
                'author' => $story->author ? [
                    'id' => $story->author->id,
                    'name' => $story->author->name,
                    'username' => $story->author->username,
                    'avatar' => $story->author->avatar,
                ] : null,
            ])
            ->all();
    }
}
