<?php

namespace App\DeltaSuryaSdk\V1;

use App\DeltaSuryaSdk\V1\Medicine\Medicine;
use DateTimeInterface;
use Illuminate\Support\Collection;

class DeltaSuryaSdk
{
    public function medicine(): Medicine
    {
        return app(Medicine::class);
    }

    public function medicineList(): Collection
    {
        return $this->medicine()->all();
    }

    public function medicinePrice(string $medicineId, string|DateTimeInterface|null $date = null): ?int
    {
        return $this->medicine()->price($medicineId, $date);
    }
}
