<?php

namespace App\DeltaSuryaSdk\V1;

use Illuminate\Support\Facades\Facade;

/**
 * @method static Medicine medicine()
 * @method static \Illuminate\Support\Collection medicineList()
 * @method static int|null medicinePrice(string $medicineId, string|DateTimeInterface|null $date = null)
 */
class DeltaSurya extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeltaSuryaSdk::class;
    }
}
