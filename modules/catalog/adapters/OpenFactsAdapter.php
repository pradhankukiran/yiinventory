<?php

declare(strict_types=1);

namespace app\modules\catalog\adapters;

use app\modules\catalog\contracts\CatalogSourceAdapter;
use app\modules\catalog\dto\CatalogSourceResult;

final class OpenFactsAdapter extends AbstractJsonCatalogAdapter implements CatalogSourceAdapter
{
    public function __construct(
        \GuzzleHttp\ClientInterface $client,
        private readonly string $key,
        private readonly string $label,
        private readonly string $baseUrl,
    ) {
        parent::__construct($client);
    }

    public function key(): string
    {
        return $this->key;
    }

    public function label(): string
    {
        return $this->label;
    }

    public function supports(string $identifier): bool
    {
        return preg_match('/^\d{8,14}$/', $identifier) === 1;
    }

    public function lookup(string $identifier): ?CatalogSourceResult
    {
        $fields = implode(',', [
            'product_name',
            'generic_name',
            'brands',
            'categories',
            'image_front_url',
            'ingredients_text',
            'allergens',
            'nutrition_grades',
            'quantity',
        ]);
        $payload = $this->getJson(sprintf('%s/api/v2/product/%s.json?fields=%s', $this->baseUrl, $identifier, $fields));

        if (($payload['status'] ?? 0) !== 1 || !isset($payload['product']) || !is_array($payload['product'])) {
            return null;
        }

        $product = $payload['product'];
        $name = $this->firstString($product, ['product_name', 'generic_name']);

        return new CatalogSourceResult(
            sourceKey: $this->key,
            sourceLabel: $this->label,
            identifier: $identifier,
            name: $name,
            brand: $this->firstString($product, ['brands']),
            category: $this->firstString($product, ['categories']),
            description: $this->firstString($product, ['ingredients_text']),
            imageUrl: $this->firstString($product, ['image_front_url']),
            attributes: [
                'quantity' => $product['quantity'] ?? null,
                'allergens' => $product['allergens'] ?? null,
                'nutrition_grade' => $product['nutrition_grades'] ?? null,
            ],
            confidence: $name !== null ? 0.92 : 0.65,
        );
    }
}
