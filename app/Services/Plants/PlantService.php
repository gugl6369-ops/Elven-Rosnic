<?php

namespace App\Services\Plants;

use App\Models\Genus;
use App\Models\Comment;
use App\Models\Plant;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class PlantService
{
    /** @return array{genus: Genus, plants: Collection<int, Plant>, plantId: int, commentSort: string} */
    public function view(Plant $plant, string $commentSort = 'newest'): array
    {
        $genus = $plant->genus()->firstOrFail();
        $commentDirection = $commentSort === 'oldest' ? 'asc' : 'desc';

        $userId = auth()->id();
        $plants = $genus->plants()
            ->with([
                'tags:id,name,category',
                'recipes' => fn ($query) => $query->withCount('favorites')->when($userId, fn ($recipes) => $recipes->withExists([
                    'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $userId),
                ])),
                'comments' => fn ($query) => $query
                    ->where('is_deleted', false)
                    ->with('user:id,name,username')
                    ->withCount([
                        'reactions as likes_count' => fn ($query) => $query->where('reaction_type', 'like'),
                        'reactions as dislikes_count' => fn ($query) => $query->where('reaction_type', 'dislike'),
                    ])
                    ->with(['reactions' => fn ($query) => $query
                        ->where('user_id', $userId)
                        ->select('comment_id', 'reaction_type')])
                    ->orderBy('created_at', $commentDirection),
            ])
            ->withCount('favorites')
            ->when($userId, fn ($query) => $query->withExists([
                'favorites as is_favorite' => fn ($favorites) => $favorites->where('user_id', $userId),
            ]))
            ->orderBy('id')
            ->get();

        $plants->each(fn (Plant $plant) => $plant->comments->each(function (Comment $comment): void {
            $comment->setAttribute('reaction_counts', [
                'like' => (int) $comment->likes_count,
                'dislike' => (int) $comment->dislikes_count,
            ]);
            $comment->setAttribute('user_reaction', $comment->reactions->first()?->reaction_type);
            $comment->makeHidden(['likes_count', 'dislikes_count']);
            $comment->unsetRelation('reactions');
        }));

        return [
            'genus' => $genus,
            'plants' => $plants,
            'plantId' => $plant->id,
            'commentSort' => $commentSort,
        ];
    }



    public function create(array|FormRequest $data): Plant
    {
        $tagIds = $data['tag_ids'] ?? [];
        $image = $data['image'] ?? null;
        unset($data['tag_ids'], $data['image']);

        Genus::query()->findOrFail($data['genus_id']);

        if ($image instanceof UploadedFile) {
            $path = $image->store('plants', 'public');
            $data['image_url'] = '/storage/'.$path;
        }

        $plant = Plant::query()->create($data);
        $plant->tags()->sync($tagIds);

        return $plant;
    }

    public function update(Plant $plant, array $data): Plant
    {
        $tagIds = $data['tag_ids'] ?? [];
        $image = $data['image'] ?? null;
        unset($data['tag_ids'], $data['image']);

        if ($image instanceof UploadedFile) {
            $path = $image->store('plants', 'public');
            $data['image_url'] = '/storage/'.$path;
        }

        $plant->update($data);
        $plant->tags()->sync($tagIds);

        return $plant;
    }

    public function delete(int $plantId): bool
    {
        return Plant::query()->findOrFail($plantId)->delete();
    }


    public function getPlants(): Collection
    {
        return Plant::query()
            ->with([
                'genus:id,name,subname',
                'tags:id,name,category',
            ])
            ->withCount('favorites')
            ->orderBy('id')
            ->get();
    }

    public function viewCreate(): array {
        $genus = $this->getGenus();
        $tag = $this->getTag();

        $query = ['genus' => $genus, 'tags' => $tag];

        return $query;
    }

    private function getGenus(){

        return Genus::query()->orderBy('id')->get(['id', 'name', 'subname']);

    }
    /** @return array<string, list<array{id: int, name: string}>> */
    public function getTag(): array
    {
        return Tag::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get(['id', 'name', 'category'])
            ->groupBy('category')
            ->map(fn ($tags) => $tags
                ->map(fn (Tag $tag) => [
                    'id' => $tag->id,
                    'name' => $tag->name,
                ])
                ->values())
            ->toArray();
    }
}
