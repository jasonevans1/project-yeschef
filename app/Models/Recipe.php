<?php

namespace App\Models;

use App\Enums\MealType;
use Database\Factories\RecipeFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Recipe extends Model
{
    /** @use HasFactory<RecipeFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'prep_time',
        'cook_time',
        'servings',
        'meal_type',
        'cuisine',
        'difficulty',
        'dietary_tags',
        'instructions',
        'image_url',
        'source_url',
    ];

    protected $casts = [
        'dietary_tags' => 'array',
        'meal_type' => MealType::class,
        'prep_time' => 'integer',
        'cook_time' => 'integer',
        'servings' => 'integer',
    ];

    // Relationships

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsToMany<Ingredient, $this, Pivot, 'pivot'>
     */
    public function ingredients(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'recipe_ingredients')
            ->withPivot('quantity', 'unit', 'sort_order', 'notes')
            ->withTimestamps()
            ->orderBy('recipe_ingredients.sort_order');
    }

    /**
     * @return HasMany<RecipeIngredient, $this>
     */
    public function recipeIngredients(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<MealAssignment, $this>
     */
    public function mealAssignments(): HasMany
    {
        return $this->hasMany(MealAssignment::class);
    }

    /**
     * @return MorphMany<ContentShare, $this>
     */
    public function contentShares(): MorphMany
    {
        return $this->morphMany(ContentShare::class, 'shareable');
    }

    // Scopes

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeAccessibleBy(Builder $query, User $user): Builder
    {
        return $query->where(function ($q) use ($user) {
            $q->whereNull('user_id')
                ->orWhere('user_id', $user->id)
                ->orWhereHas('contentShares', function ($sq) use ($user) {
                    $sq->where('recipient_id', $user->id);
                })
                ->orWhereIn('user_id', function ($sq) use ($user) {
                    $sq->select('owner_id')
                        ->from('content_shares')
                        ->where('recipient_id', $user->id)
                        ->where('share_all', true)
                        ->where('shareable_type', self::class);
                });
        });
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeImported(Builder $query): Builder
    {
        return $query->whereNotNull('source_url');
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeManual(Builder $query): Builder
    {
        return $query->whereNull('source_url');
    }

    // Computed Attributes

    public function getTotalTimeAttribute(): ?int
    {
        if ($this->prep_time === null && $this->cook_time === null) {
            return null;
        }

        return ($this->prep_time ?? 0) + ($this->cook_time ?? 0);
    }

    public function getIsSystemRecipeAttribute(): bool
    {
        return $this->user_id === null;
    }

    public function getIngredientCountAttribute(): int
    {
        return $this->recipeIngredients()->count();
    }
}
