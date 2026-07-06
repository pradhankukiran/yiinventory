<?php

declare(strict_types=1);

namespace app\modules\catalog\services;

use app\modules\catalog\adapters\OpenFactsAdapter;
use app\modules\catalog\adapters\OpenLibraryAdapter;
use app\modules\catalog\adapters\UpcItemDbAdapter;
use GuzzleHttp\Client;

final class CatalogLookupServiceFactory
{
    public function create(): CatalogLookupService
    {
        $client = new Client();

        return new CatalogLookupService([
            new OpenFactsAdapter($client, 'open-food-facts', 'Open Food Facts', 'https://world.openfoodfacts.org'),
            new OpenFactsAdapter($client, 'open-products-facts', 'Open Products Facts', 'https://world.openproductsfacts.org'),
            new OpenFactsAdapter($client, 'open-beauty-facts', 'Open Beauty Facts', 'https://world.openbeautyfacts.org'),
            new OpenFactsAdapter($client, 'open-pet-food-facts', 'Open Pet Food Facts', 'https://world.openpetfoodfacts.org'),
            new UpcItemDbAdapter($client),
            new OpenLibraryAdapter($client),
        ]);
    }
}
