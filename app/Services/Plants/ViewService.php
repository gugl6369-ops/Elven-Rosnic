<?php

namespace App\Services\Plants;

use App\Models\Plant;

class ViewService
{
    /** @return array{genus: \App\Models\Genus, plants: \Illuminate\Database\Eloquent\Collection<int, Plant>, plantId: int} */
    public function view(Plant $plant): array
    {
        $genus = $plant->genus()->firstOrFail();

        $plants = $genus->plants()
            ->with([
                'tags:id,name,category',
                'comments' => fn ($query) => $query
                    ->where('is_deleted', false)
                    ->with('user:id,name,username')
                    ->orderByDesc('created_at'),
            ])
            ->withCount('favorites')
            ->orderBy('id')
            ->get();

        return [
            'genus' => $genus,
            'plants' => $plants,
            'plantId' => $plant->id,
        ];
    }
}
