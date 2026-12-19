<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use UnexpectedValueException;

class UpstreamProfileClient
{
    public function fetch(string $profileId, ?string $format = null): array
    {
        if (! preg_match('/\A[A-Za-z0-9_-]+\z/', $profileId)) {
            throw new InvalidArgumentException('Invalid profile ID.');
        }

        $response = Http::baseUrl(config('services.upstream_api.url'))
            ->acceptJson()
            ->withoutRedirecting()
            ->timeout(5)
            ->get('/api/profiles/'.$profileId, $format === null ? [] : ['format' => $format])
            ->throw();

        $payload = $response->json();

        if (! is_array($payload)) {
            throw new UnexpectedValueException('The upstream API did not return a JSON object.');
        }

        return $payload;
    }
}
