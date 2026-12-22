<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'grocery_category_exclusions',
        'pantry_items',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'grocery_category_exclusions' => 'array',
            'pantry_items' => 'array',
        ];
    }

    /**
     * Get the user's personal recipes
     *
     * @return HasMany<Recipe, $this>
     */
    public function recipes(): HasMany
    {
        return $this->hasMany(Recipe::class);
    }

    /**
     * Get the user's meal plans
     *
     * @return HasMany<MealPlan, $this>
     */
    public function mealPlans(): HasMany
    {
        return $this->hasMany(MealPlan::class);
    }

    /**
     * Get the user's grocery lists
     *
     * @return HasMany<GroceryList, $this>
     */
    public function groceryLists(): HasMany
    {
        return $this->hasMany(GroceryList::class);
    }

    /**
     * Get the user's item templates (personal autocomplete history)
     *
     * @return HasMany<UserItemTemplate, $this>
     */
    public function itemTemplates(): HasMany
    {
        return $this->hasMany(UserItemTemplate::class);
    }

    /**
     * Get shares this user has created (as owner)
     *
     * @return HasMany<ContentShare, $this>
     */
    public function outgoingShares(): HasMany
    {
        return $this->hasMany(ContentShare::class, 'owner_id');
    }

    /**
     * Get shares this user has received (as recipient)
     *
     * @return HasMany<ContentShare, $this>
     */
    public function incomingShares(): HasMany
    {
        return $this->hasMany(ContentShare::class, 'recipient_id');
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}
