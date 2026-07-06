<?php

declare(strict_types=1);

namespace app\modules\catalog\services;

use app\modules\catalog\contracts\CatalogSourceAdapter;
use app\modules\catalog\dto\CatalogSourceResult;
use Throwable;
use Yii;

final class CatalogLookupService
{
    /**
     * @param CatalogSourceAdapter[] $adapters
     */
    public function __construct(private readonly array $adapters)
    {
    }

    /**
     * @return CatalogSourceAdapter[]
     */
    public function adapters(): array
    {
        return $this->adapters;
    }

    /**
     * @return CatalogSourceResult[]
     */
    public function lookup(string $identifier, string $source = 'auto'): array
    {
        $results = [];

        foreach ($this->matchingAdapters($identifier, $source) as $adapter) {
            try {
                $result = $adapter->lookup($identifier);
            } catch (Throwable $exception) {
                Yii::warning([
                    'source' => $adapter->key(),
                    'identifier' => $identifier,
                    'message' => $exception->getMessage(),
                ], __METHOD__);

                continue;
            }

            if ($result !== null) {
                $results[] = $result;
            }
        }

        usort($results, static fn (CatalogSourceResult $a, CatalogSourceResult $b): int => $b->confidence <=> $a->confidence);

        return $results;
    }

    /**
     * @return CatalogSourceAdapter[]
     */
    private function matchingAdapters(string $identifier, string $source): array
    {
        return array_values(array_filter(
            $this->adapters,
            static fn (CatalogSourceAdapter $adapter): bool => (
                $source === 'auto' || $adapter->key() === $source
            ) && $adapter->supports($identifier),
        ));
    }
}
