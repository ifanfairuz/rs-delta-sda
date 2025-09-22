<?php

namespace App\Models;

use App\DeltaSuryaSdk\V1\DeltaSurya;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeDetail extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'recipe_id',
        'medicine_id',
        'medicine_name',
        'medicine_price',
        'qty',
        'dosage',
        'frequency',
        'duration',
        'duration_unit',
        'eating',
        'instructions',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'frequency' => 'array',
    ];

    /**
     * recipe details for a recipe.
     */
    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    /**
     * recipe dosage info
     */
    public static function getDosageInfo($dosage, $duration, $duration_unit, $frequency, $eating): string
    {
        $duration_unit = match ($duration_unit) {
            'H' => 'Jam',
            'D' => 'Hari',
            'W' => 'Minggu',
            'M' => 'Bulan',
            'Y' => 'Tahun',
        };
        $frequency = sizeof($frequency) . " (" . implode(', ', $frequency) . ")";
        $eating = match ($eating) {
            'A' => 'Sesudah Makan',
            'B' => 'Sebelum Makan',
        };
        return "{$dosage} x {$frequency} x {$duration} ({$duration_unit}) / ({$eating})";
    }

    /**
     * recipe dosage info
     */
    public function dosageInfo(): string
    {
        return self::getDosageInfo($this->dosage, $this->duration, $this->duration_unit, $this->frequency, $this->eating);
    }

    /**
     * recipe price
     */
    public function getPrice(): int
    {
        return DeltaSurya::medicinePrice($this->medicine_id, $this->recipe->checkup->date);
    }
}
