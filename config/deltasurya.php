<?php

return [
    /*
    |--------------------------------------------------------------------------
    | DeltaSurya API
    |--------------------------------------------------------------------------
    |
    | This is the configuration for the DeltaSurya API.
    |
    */
    'base_url' => env('DELTASURYA_API_URL', 'http://recruitment.rsdeltasurya.com/api'),
    'email' => env('DELTASURYA_API_EMAIL', 'ifanfairuz@gmail.com'),
    'password' => env('DELTASURYA_API_PASSWORD', ''),

    /*
    |--------------------------------------------------------------------------
    | API Cache
    |--------------------------------------------------------------------------
    |
    | This is the configuration for the API cache.
    |
    */
    'cache' => boolval(env('DELTASURYA_API_CACHE', true)),
    'cache_ttl' => env('DELTASURYA_API_CACHE_TTL', 60), // in minutes
    'cache_prefix' => env('DELTASURYA_API_CACHE_PREFIX', 'deltasurya'),
];
