<?php

namespace App\DeltaSuryaSdk\V1\Lib;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Traits\Macroable;

trait Cacheable
{
    /**
     * The cache prefix.
     */
    protected function cachePrefix(): string
    {
        return config('deltasurya.cache_prefix');
    }

    /**
     * Get the cache key.
     */
    protected function cacheKey(?string $key = null): string
    {
        return $this->cachePrefix() . ($key ? ":{$key}" : '');
    }

    /**
     * Get is cache enabled.
     */
    protected function isCacheEnabled(): bool
    {
        return config('deltasurya.cache');
    }

    /**
     * Get the cache ttl in seconds.
     */
    protected function cacheTtl(): int
    {
        return config('deltasurya.cache_ttl') * 60;
    }

    /**
     * cacheable closure.
     */
    protected function cache(string $key, callable $callback): mixed
    {
        if (!$this->isCacheEnabled()) {
            return $callback();
        }

        return Cache::remember($this->cacheKey($key), $this->cacheTtl(), $callback);
    }
}
