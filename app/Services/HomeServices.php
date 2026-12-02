<?php

namespace App\Services;

use App\Models\Plant;
use App\Models\Story;
use App\Models\User;
use Illuminate\Support\Facades\Schema;

class HomeServices
{
    public function show(?User $user): array
    {
        return [
            'story' => $this->stories(),
            'plant' => [
                'history' => $this->history($user),
                'recommendations' => $this->plants($user),
            ],
        ];
    }

    /**
     * @return array{data: list<array<string, mixed>>, current_page: int, last_page: int, per_page: int, total: int}
     */
    private function plants(?User $user): array
    {
        $page = $this->plantQuery($user)->paginate(8);

        return [
            'data' => $page->getCollection()->map(fn (Plant $plant) => $this->plantPayload($plant))->values()->all(),
            'current_page' => $page->currentPage(),
            'last_page' => $page->lastPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function history(?User $user): array
    {
        return $this->plantQuery($user)
            ->limit(8)
            ->get()
            ->map(fn (Plant $plant) => $this->plantPayload($plant))
            ->all();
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
            ])
            ->all();
    }
}
