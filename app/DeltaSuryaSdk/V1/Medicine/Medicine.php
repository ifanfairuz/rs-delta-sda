<?php

namespace App\DeltaSuryaSdk\V1\Medicine;

use App\DeltaSuryaSdk\V1\Lib\Cacheable;
use App\DeltaSuryaSdk\V1\Lib\HttpClient;
use DateTimeInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Medicine
{
    use Cacheable;

    /**
     * Create a new instance.
     */
    public function __construct(
        protected HttpClient $http
    ) {}

    /**
     * Get all medicines.
     */
    public function all(): Collection
    {
        return $this->cache('medicines', fn() => collect($this->http->request()
            ->get('/v1/medicines')
            ->json('medicines')));
    }

    /**
     * Get medicine price on a specific date.
     * 
     * @param string $medicineId
     * @param DateTimeInterface $date - the date to get the price default is today
     * 
     * @return int
     */
    public function price(string $medicineId, string|DateTimeInterface|null $date = null): ?int
    {
        if ($date) {
            $date = Carbon::parse($date);
        } else {
            $date = Carbon::today();
        }

        $prices = $this->cache("medicine_price:{$medicineId}", fn() => $this->http->request()
            ->get("/v1/medicines/{$medicineId}/prices")
            ->json('prices'));

        foreach ($prices as $price) {
            if (!empty(@$price['start_date']['value'])) {
                $startDate = Carbon::parse($price['start_date']['value']);

                if (!empty(@$price['end_date']['value'])) {
                    $endDate = Carbon::parse($price['end_date']['value']);
                    if ($date->gte($startDate) && $date->lte($endDate)) {
                        return $price['unit_price'];
                    }
                } else if ($date->gte($startDate)) {
                    return $price['unit_price'];
                }
            }
        }

        return null;
    }
}
