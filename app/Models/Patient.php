<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Patient extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<string>
     */
    protected $fillable = [
        'uid',
        'name',
        'gender',
        'birthday',
        'marital_status',
        'address',
        'phone',
        'blood',
    ];

    /**
     * boot the model.
     */
    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uid = Str::ulid();
        });
    }

    public function age(): int
    {
        return now()->diffInYears($this->birthday, true);
    }
}
