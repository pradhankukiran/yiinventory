<?php

declare(strict_types=1);

namespace app\modules\catalog\contracts;

use app\modules\catalog\dto\CatalogSourceResult;

interface CatalogSourceAdapter
{
    public function key(): string;

    public function label(): string;

    public function supports(string $identifier): bool;

    public function lookup(string $identifier): ?CatalogSourceResult;
}
