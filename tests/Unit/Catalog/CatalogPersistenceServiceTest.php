<?php

declare(strict_types=1);

namespace app\tests\Unit\Catalog;

use app\modules\catalog\dto\CatalogSourceResult;
use app\modules\catalog\models\CatalogProduct;
use app\modules\catalog\models\InventoryListing;
use app\modules\catalog\services\CatalogPersistenceService;
use Codeception\Test\Unit;
use Yii;
use yii\db\Migration;

final class CatalogPersistenceServiceTest extends Unit
{
    private Migration $_migration;

    protected function _before(): void
    {
        require_once Yii::getAlias('@app/migrations/m260707_030000_create_catalog_tables.php');

        $this->_migration = new \m260707_030000_create_catalog_tables();
        $this->_migration->db = Yii::$app->db;
        $this->_migration->safeUp();
    }

    protected function _after(): void
    {
        $this->_migration->safeDown();
    }

    public function testItPersistsImportedResultAsDraftListing(): void
    {
        $listing = (new CatalogPersistenceService())->saveImportedResult($this->sourceResult());

        $this->assertSame(1, (int) CatalogProduct::find()->count());
        $this->assertSame(1, (int) InventoryListing::find()->count());
        $this->assertSame('Nutella', $listing->local_title);
        $this->assertSame('draft', $listing->status);
        $this->assertSame('OPEN-24010701', $listing->sku);
        $this->assertSame('nutella', $listing->seo_slug);
    }

    public function testItDoesNotDuplicateListingForSameSourceResult(): void
    {
        $service = new CatalogPersistenceService();

        $firstListing = $service->saveImportedResult($this->sourceResult());
        $secondListing = $service->saveImportedResult($this->sourceResult());

        $this->assertSame($firstListing->id, $secondListing->id);
        $this->assertSame(1, (int) CatalogProduct::find()->count());
        $this->assertSame(1, (int) InventoryListing::find()->count());
    }

    private function sourceResult(): CatalogSourceResult
    {
        return new CatalogSourceResult(
            sourceKey: 'open-food-facts',
            sourceLabel: 'Open Food Facts',
            identifier: '3017624010701',
            name: 'Nutella',
            brand: 'Ferrero',
            category: 'Spreads',
            description: 'Hazelnut cocoa spread',
            imageUrl: 'https://example.com/nutella.jpg',
            attributes: ['allergens' => 'nuts'],
            confidence: 0.92,
        );
    }
}
