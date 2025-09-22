<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    public const NOT_PROCESSED = 'NOT_PROCESSED';
    public const PROCESSED = 'PROCESSED';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'checkup_id',
        'apoteker_id',
        'status',
    ];

    /**
     * recipe details for a recipe.
     */
    public function checkup(): BelongsTo
    {
        return $this->belongsTo(Checkup::class);
    }

    /**
     * recipe details for a recipe.
     */
    public function apoteker(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * recipe details for a recipe.
     */
    public function details(): HasMany
    {
        return $this->hasMany(RecipeDetail::class);
    }

    /**
     * Total price of the recipe.
     */
    public function totalPrice(): int
    {
        return $this->details->reduce(function ($carry, RecipeDetail $detail) {
            return $carry + $detail->medicine_price * $detail->qty;
        }, 0);
    }
}
