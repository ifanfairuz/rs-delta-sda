<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Checkup extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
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
}
