<?php

namespace App\Services\Catalog;

use App\Models\Plant;
use App\Models\Recipe;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class CatalogService
{
    /** @return Collection<int, Plant> */
    public function getCatalog(?User $user = null, ?int $tagId = null): Collection
    {
        return $this->catalogQuery($user, $tagId)
            ->orderBy('plant.id')
            ->get();
    }

    /** @return Collection<int, Tag> */
    public function getTags(): Collection
    {
        return Tag::query()->orderBy('category')->orderBy('name')->get();
    }

    /** @return Collection<int, Recipe> */
    public function getRecipes(string $search = '', ?User $user = null, ?int $tagId = null): Collection
    {
        $query = Recipe::query()->with(['plants:id,name,genus_id', 'tags:id,name,category'])->withCount('favorites');

        if ($user) {
            $query->withExists(['favorites as is_favorite' => fn (Builder $favorites) => $favorites->where('user_id', $user->id)]);
        }
        if ($tagId !== null) {
            $query->where(fn (Builder $recipes) => $recipes
                ->whereHas('tags', fn (Builder $tags) => $tags->whereKey($tagId))
                ->orWhereHas('plants.tags', fn (Builder $tags) => $tags->whereKey($tagId)));
        }
        if (trim($search) !== '') {
            $like = '%'.trim($search).'%';
            $query->where(fn (Builder $recipes) => $recipes
                ->where('name', 'ILIKE', $like)
                ->orWhere('additional', 'ILIKE', $like)
                ->orWhere('description', 'ILIKE', $like)
                ->orWhere('recipe', 'ILIKE', $like)
                ->orWhereHas('plants', fn (Builder $plants) => $plants->where('name', 'ILIKE', $like)
                    ->orWhereHas('genus', fn (Builder $genus) => $genus->where('name', 'ILIKE', $like)->orWhere('subname', 'ILIKE', $like))));
        }

        return $query->orderBy('id')->get();
    }

    /** @return Collection<int, Plant> */
    public function search(string $input, ?User $user = null, ?int $tagId = null): Collection
    {
        $term = trim($input);

        if ($term === '') {
            return $this->getCatalog($user, $tagId);
        }

        $like = "%{$term}%";

        return $this->catalogQuery($user, $tagId)
            ->leftJoin('genus', 'genus.id', '=', 'plant.genus_id')
            ->where(function (Builder $query) use ($term, $like): void {
                $query
                    ->whereFullText('plant.name', $term, ['language' => 'simple'])
                    ->orWhereFullText('plant.description', $term, ['language' => 'simple'])
                    ->orWhere('genus.name', 'ILIKE', $like)
                    ->orWhere('genus.subname', 'ILIKE', $like);
            })
            ->orderBy('plant.id')
            ->get();
    }

    /** @return Builder<Plant> */
    private function catalogQuery(?User $user, ?int $tagId): Builder
    {
        $query = Plant::query()
            ->with('genus:id,name,subname')
            ->with('tags:id,name,category')
            ->withCount('favorites');

        if ($tagId !== null) {
            $query->whereHas('tags', fn (Builder $tags) => $tags->whereKey($tagId));
        }

        if ($user) {
            $query->withExists([
                'favorites as is_favorite' => fn (Builder $favorites) => $favorites->where('user_id', $user->id),
            ]);
        }

        return $query;
    }
}
