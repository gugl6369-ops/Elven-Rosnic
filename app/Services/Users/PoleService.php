<?php

namespace App\Services\Users;

use App\Models\Pole;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PoleService
{
    public function forUser(User $user): array
    {
        $pole = $user->pole;
        $favorites = $user->favoritePlants()->get(['plant.id', 'name', 'image_url']);

        return [
            'pole' => [
                'id' => $pole?->id,
                'background' => $pole?->background,
                'plants' => $pole?->plants()->whereIn('plant.id', $favorites->pluck('id'))
                    ->get(['plant.id', 'name', 'image_url'])
                    ->map(fn ($plant) => array_merge($plant->only(['id', 'name', 'image_url']), [
                        'x' => (float) $plant->pivot->x,
                        'y' => (float) $plant->pivot->y,
                        'size' => (float) $plant->pivot->size,
                        'rotate' => (float) $plant->pivot->rotate,
                    ]))->all() ?? [],
            ],
            'favoritePlants' => $favorites->map(fn ($plant) => $plant->only(['id', 'name', 'image_url']))->all(),
        ];
    }

    public function update(User $user, array $data): void
    {
        $pole = $user->pole ?? tap(Pole::query()->create(), fn ($pole) => $user->update(['pole_id' => $pole->id]));
        $plants = $data['plants'] ?? [];
        $ids = collect($plants)->pluck('id');

        if ($user->favoritePlants()->whereIn('plant.id', $ids)->count() !== $ids->count()) {
            throw ValidationException::withMessages(['plants' => 'На поле можно размещать только избранные растения.']);
        }

        $oldBackground = $pole->background;
        $file = $data['background'] ?? null;
        $path = $file instanceof UploadedFile ? $file->store('poles', 'public') : null;
        if ($file instanceof UploadedFile && ! $path) {
            throw ValidationException::withMessages(['background' => 'Не удалось сохранить файл фона.']);
        }
        $background = $path ? '/storage/'.$path : null;

        DB::transaction(function () use ($pole, $plants, $background): void {
            $positions = collect($plants)->mapWithKeys(fn ($plant) => [$plant['id'] => [
                'x' => $plant['x'], 'y' => $plant['y'],
                'size' => $plant['size'] ?? 1, 'rotate' => $plant['rotate'] ?? 0,
            ]]);
            $pole->plants()->sync($positions->all());
            if ($background) $pole->update(['background' => $background]);
        });

        if ($background && is_string($oldBackground) && str_starts_with($oldBackground, '/storage/')) {
            Storage::disk('public')->delete(substr($oldBackground, 9));
        }
    }
}
