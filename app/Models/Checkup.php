<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Checkup extends Model
{
    protected $keyType = 'string';
    protected $primaryKey = 'id';
    public $incrementing = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'id',
        'doctor_id',
        'patient_id',
        'date',
        'height',
        'weight',
        'blood',
        'systole',
        'diastole',
        'pulse',
        'temperature',
        'respiratory_rate',
        'oxygen_saturation',
        'note',
    ];

    /**
     * boot the model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->id = Str::uuid();
        });
    }

    /**
     * Checkup for a patient.
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Checkup for a doctor.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Checkup documents.
     */
    public function docs(): HasMany
    {
        return $this->hasMany(DocCheckup::class);
    }

    /**
     * Checkup recipes.
     */
    public function recipe(): HasOne
    {
        return $this->hasOne(Recipe::class)->withDefault([
            'status' => Recipe::NOT_PROCESSED,
        ]);
    }

    /**
     * Checkup medicines.
     */
    public function medicines(): HasManyThrough
    {
        return $this->hasManyThrough(RecipeDetail::class, Recipe::class, 'checkup_id', 'recipe_id');
    }
}
