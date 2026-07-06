<?php

declare(strict_types=1);

namespace app\modules\catalog\adapters;

use app\modules\catalog\contracts\CatalogSourceAdapter;
use app\modules\catalog\dto\CatalogSourceResult;

final class UpcItemDbAdapter extends AbstractJsonCatalogAdapter implements CatalogSourceAdapter
{
    public function key(): string
    {
        return 'upcitemdb';
    }

    public function label(): string
    {
        return 'UPCitemdb';
    }

    public function supports(string $identifier): bool
    {
        return preg_match('/^\d{8,14}$/', $identifier) === 1;
    }

    public function lookup(string $identifier): ?CatalogSourceResult
    {
        $payload = $this->getJson('https://api.upcitemdb.com/prod/trial/lookup?upc=' . rawurlencode($identifier));
        $item = $payload['items'][0] ?? null;

        if (!is_array($item)) {
            return null;
        }

        $images = $item['images'] ?? [];

        return new CatalogSourceResult(
            sourceKey: $this->key(),
            sourceLabel: $this->label(),
            identifier: $identifier,
            name: $this->firstString($item, ['title']),
            brand: $this->firstString($item, ['brand']),
            category: $this->firstString($item, ['category']),
            description: $this->firstString($item, ['description']),
            imageUrl: is_array($images) ? ($images[0] ?? null) : null,
            attributes: [
                'lowest_recorded_price' => $item['lowest_recorded_price'] ?? null,
                'highest_recorded_price' => $item['highest_recorded_price'] ?? null,
            ],
            confidence: isset($item['title']) ? 0.82 : 0.55,
        );
    }
}
