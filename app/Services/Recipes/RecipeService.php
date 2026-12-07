<?php

namespace App\Services\Recipes;

use App\Models\Recipe;
use App\Models\Plant;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class RecipeService
{
    public function all()
    {
        return Recipe::query()->with(['plants:id,name', 'tags:id,name,category'])->orderBy('id', 'desc')->get([
            'id', 'name', 'additional', 'description', 'advice', 'recipe', 'healthy', 'image_url', 'ingredients',
        ]);
    }

    public function view(Recipe $recipe, ?User $user, string $commentSort): array
    {
        $userId = $user?->id;
        $recipe = Recipe::query()
            ->with([
                'plants:id,name,image_url,genus_id',
                'plants.genus:id,name,subname',
                'tags:id,name,category',
                'comments' => fn ($query) => $query->where('is_deleted', false)
                    ->with('user:id,name,username')
                    ->withCount([
                        'reactions as likes_count' => fn ($reactions) => $reactions->where('reaction_type', 'like'),
                        'reactions as dislikes_count' => fn ($reactions) => $reactions->where('reaction_type', 'dislike'),
                    ])
                    ->with(['reactions' => fn ($reactions) => $reactions
                        ->where('user_id', $userId)->select('comment_id', 'reaction_type')])
                    ->orderBy('created_at', $commentSort === 'oldest' ? 'asc' : 'desc'),
            ])
            ->withCount('favorites')
            ->when($userId, fn ($query) => $query->withExists([
                'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $userId),
            ]))
            ->findOrFail($recipe->id);

        $recipe->comments->each(function (Comment $comment): void {
            $comment->setAttribute('reaction_counts', ['like' => (int) $comment->likes_count, 'dislike' => (int) $comment->dislikes_count]);
            $comment->setAttribute('user_reaction', $comment->reactions->first()?->reaction_type);
            $comment->makeHidden(['likes_count', 'dislikes_count']);
            $comment->unsetRelation('reactions');
        });

        return ['recipe' => $recipe, 'commentSort' => $commentSort];
    }

    public function plants()
    {
        return Plant::query()->orderBy('name')->get(['id', 'name']);
    }

    public function create(array $data): Recipe
    {
        $plantIds = $data['plant_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $image = $data['image'] ?? null;
        unset($data['plant_ids'], $data['tag_ids'], $data['image']);
        if ($image instanceof UploadedFile) {
            $data['image_url'] = '/storage/'.$image->store('recipes', 'public');
        }
        $recipe = Recipe::query()->create($data);
        $recipe->plants()->sync($plantIds);
        $recipe->tags()->sync($tagIds);
        return $recipe;
    }

    public function update(Recipe $recipe, array $data): Recipe
    {
        $plantIds = $data['plant_ids'] ?? [];
        $tagIds = $data['tag_ids'] ?? [];
        $image = $data['image'] ?? null;
        unset($data['plant_ids'], $data['tag_ids'], $data['image']);
        if ($image instanceof UploadedFile) {
            $oldImage = $recipe->image_url;
            $data['image_url'] = '/storage/'.$image->store('recipes', 'public');
            if (str_starts_with($oldImage ?? '', '/storage/')) Storage::disk('public')->delete(substr($oldImage, 9));
        }
        $recipe->update($data);
        $recipe->plants()->sync($plantIds);
        $recipe->tags()->sync($tagIds);
        return $recipe;
    }

    public function delete(Recipe $recipe): void
    {
        $recipe->delete();
    }
}
