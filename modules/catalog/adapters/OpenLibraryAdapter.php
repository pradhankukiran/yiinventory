<?php

declare(strict_types=1);

namespace app\modules\catalog\adapters;

use app\modules\catalog\contracts\CatalogSourceAdapter;
use app\modules\catalog\dto\CatalogSourceResult;

final class OpenLibraryAdapter extends AbstractJsonCatalogAdapter implements CatalogSourceAdapter
{
    public function key(): string
    {
        return 'open-library';
    }

    public function label(): string
    {
        return 'Open Library';
    }

    public function supports(string $identifier): bool
    {
        return preg_match('/^(?:\d{9}[\dX]|\d{13})$/', $identifier) === 1;
    }

    public function lookup(string $identifier): ?CatalogSourceResult
    {
        $payload = $this->getJson('https://openlibrary.org/isbn/' . rawurlencode($identifier) . '.json');

        if ($payload === [] || !isset($payload['title'])) {
            return null;
        }

        $authors = $payload['authors'] ?? [];
        $authorKeys = [];

        if (is_array($authors)) {
            foreach ($authors as $author) {
                if (is_array($author) && isset($author['key'])) {
                    $authorKeys[] = $author['key'];
                }
            }
        }

        return new CatalogSourceResult(
            sourceKey: $this->key(),
            sourceLabel: $this->label(),
            identifier: $identifier,
            name: $this->firstString($payload, ['title', 'full_title']),
            brand: $authorKeys !== [] ? implode(', ', $authorKeys) : null,
            category: 'Books',
            description: is_string($payload['description'] ?? null) ? $payload['description'] : null,
            imageUrl: 'https://covers.openlibrary.org/b/isbn/' . rawurlencode($identifier) . '-L.jpg',
            attributes: [
                'publish_date' => $payload['publish_date'] ?? null,
                'publishers' => $payload['publishers'] ?? null,
                'number_of_pages' => $payload['number_of_pages'] ?? null,
            ],
            confidence: 0.9,
        );
    }
}
