<?php

declare(strict_types=1);

namespace app\tests\Unit\Catalog;

use app\modules\catalog\dto\CatalogSourceResult;
use app\modules\catalog\models\InventoryListingForm;
use app\modules\catalog\services\CatalogPersistenceService;
use Codeception\Test\Unit;
use Yii;
use yii\db\Migration;

final class InventoryListingFormTest extends Unit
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

    public function testItAppliesSellerFieldsToListing(): void
    {
        $listing = (new CatalogPersistenceService())->saveImportedResult(new CatalogSourceResult(
            sourceKey: 'open-library',
            sourceLabel: 'Open Library',
            identifier: '9780140328721',
            name: 'Matilda',
            brand: 'Roald Dahl',
            category: 'Books',
            description: 'A book listing',
            imageUrl: null,
            confidence: 0.9,
        ));

        $form = new InventoryListingForm($listing);
        $form->local_title = 'Matilda - used paperback';
        $form->price = '6.50';
        $form->stock_quantity = 3;
        $form->pickup_available = false;
        $form->delivery_radius_km = 8;
        $form->seo_slug = 'matilda-used-paperback';
        $form->seo_title = 'Matilda Used Paperback';
        $form->seo_description = 'Used paperback copy available locally.';

        $this->assertTrue($form->validate());

        $form->apply();

        $this->assertSame('Matilda - used paperback', $listing->local_title);
        $this->assertSame(650, $listing->price_cents);
        $this->assertSame(3, $listing->stock_quantity);
        $this->assertFalse((bool) $listing->pickup_available);
        $this->assertSame(8, $listing->delivery_radius_km);
        $this->assertSame('matilda-used-paperback', $listing->seo_slug);
    }
}
