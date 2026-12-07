<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $id
 * @property string $name
 * @property string|null $additional
 * @property string|null $description
 * @property string|null $advice
 * @property string $recipe
 * @property string $healthy
 * @property string|null $image_url
 * @property array<int, array{name: string, amount: string}>|null $ingredients
 */
class Recipe extends Model
{
    public $timestamps = false;

    protected $table = 'recipe';

    protected $primaryKey = 'id';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'additional',
        'description',
        'advice',
        'recipe',
        'healthy',
        'image_url',
        'ingredients',
    ];

    protected function casts(): array
    {
        return ['ingredients' => 'array'];
    }

    /** @return HasMany<RecipePlant, $this> */
    public function recipePlants(): HasMany
    {
        return $this->hasMany(RecipePlant::class, 'recipe_id');
    }

    /** @return BelongsToMany<Plant, $this, Pivot, 'pivot'> */
    public function plants(): BelongsToMany
    {
        return $this->belongsToMany(Plant::class, 'recipe_plant', 'recipe_id', 'plant_id');
    }

    /** @return BelongsToMany<Tag, $this, Pivot, 'pivot'> */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'recipe_tag', 'recipe_id', 'tag_id');
    }

    /** @return HasMany<Favorite, $this> */
    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class, 'recipe_id');
    }

    /** @return BelongsToMany<User, $this, Pivot, 'pivot'> */
    public function favoritedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorite', 'recipe_id', 'user_id')
            ->withPivot('created_at');
    }

    /** @return MorphMany<Comment, $this> */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'entity', 'entity_type', 'entity_id');
    }
}
