<?php

namespace App\DeltaSuryaSdk\V1\Lib;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class HttpClient
{
    use Cacheable;

    /**
     * The base URL for the DeltaSurya API.
     */
    public string $baseUrl;

    /**
     * The email address for api auth.
     */
    private string $email;

    /**
     * The password for api auth.
     */
    private string $password;

    public function __construct()
    {
        $this->baseUrl = config('deltasurya.base_url');
        $this->email = config('deltasurya.email');
        $this->password = config('deltasurya.password');
    }

    /**
     * Get the headers for the API.
     */
    protected function getHeaders(): array
    {
        return [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];
    }

    /**
     * Get the token from the cache.
     */
    protected function getTokenFromCache(): ?string
    {
        return Cache::get($this->cacheKey("access_token"));
    }

    /**
     * Set the token to the cache.
     */
    protected function setTokenToCache(string $token, $ttl = null): void
    {
        Cache::put($this->cacheKey("access_token"), $token, $ttl);
    }

    /**
     * Get the token for the API.
     */
    protected function getToken(): string
    {
        if ($token = $this->getTokenFromCache()) {
            return $token;
        }

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->post($this->baseUrl . '/v1/auth', [
                    'email' => $this->email,
                    'password' => $this->password,
                ])
                ->json();

            $this->setTokenToCache($response['access_token'], now()->addSeconds($response['expires_in'] - 60));

            return $response['access_token'];
        } catch (\Exception $e) {
            throw new \Exception('Failed to get token from DeltaSurya API');
        }
    }

    /**
     * Get the HTTP client.
     */
    public function request(): PendingRequest
    {
        return Http::withHeaders($this->getHeaders())
            ->withToken($this->getToken())
            ->baseUrl($this->baseUrl);
    }
}
