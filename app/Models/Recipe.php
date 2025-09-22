<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Recipe extends Model
{
    public const NOT_PROCESSED = 'NOT_PROCESSED';
    public const PROCESSED = 'PROCESSED';
    public const COMPLETED = 'COMPLETED';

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
}
