<?php

declare(strict_types=1);

namespace app\modules\catalog\dto;

final class CatalogSourceResult
{
    public function __construct(
        public readonly string $sourceKey,
        public readonly string $sourceLabel,
        public readonly string $identifier,
        public readonly ?string $name,
        public readonly ?string $brand,
        public readonly ?string $category,
        public readonly ?string $description,
        public readonly ?string $imageUrl,
        public readonly array $attributes = [],
        public readonly float $confidence = 0.0,
    ) {
    }
}
