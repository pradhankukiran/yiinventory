<?php

declare(strict_types=1);

namespace app\modules\catalog\adapters;

use GuzzleHttp\ClientInterface;
use GuzzleHttp\RequestOptions;

abstract class AbstractJsonCatalogAdapter
{
    public function __construct(protected readonly ClientInterface $client)
    {
    }

    protected function getJson(string $url): array
    {
        $response = $this->client->request('GET', $url, [
            RequestOptions::HEADERS => [
                'Accept' => 'application/json',
                'User-Agent' => 'Yiinventory/0.1 (+https://github.com)',
            ],
            RequestOptions::HTTP_ERRORS => false,
            RequestOptions::TIMEOUT => 4,
        ]);

        if ($response->getStatusCode() >= 400) {
            return [];
        }

        $payload = json_decode((string) $response->getBody(), true);

        return is_array($payload) ? $payload : [];
    }

    protected function firstString(array $payload, array $keys): ?string
    {
        foreach ($keys as $key) {
            if (isset($payload[$key]) && is_string($payload[$key]) && trim($payload[$key]) !== '') {
                return trim($payload[$key]);
            }
        }

        return null;
    }
}
