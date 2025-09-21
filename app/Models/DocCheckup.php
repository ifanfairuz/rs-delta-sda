<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocCheckup extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'checkup_id',
        'name',
        'file',
    ];

    /**
     * Checkup for a patient.
     */
    public function checkup(): BelongsTo
    {
        return $this->belongsTo(Checkup::class);
    }
}
