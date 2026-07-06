<?php

declare(strict_types=1);

namespace app\modules\catalog\services;

use app\modules\catalog\dto\CatalogSourceResult;
use app\modules\catalog\models\CatalogProduct;
use app\modules\catalog\models\InventoryListing;
use RuntimeException;
use Yii;

final class CatalogPersistenceService
{
    public function saveImportedResult(CatalogSourceResult $result): InventoryListing
    {
        $transaction = Yii::$app->db->beginTransaction();

        try {
            $product = CatalogProduct::fromSourceResult($result);

            if (!$product->save()) {
                throw new RuntimeException('Unable to save imported product.');
            }

            $listing = $product->listingRecord();

            if (!$listing instanceof InventoryListing) {
                $listing = InventoryListing::createForProduct($product);

                if (!$listing->save()) {
                    throw new RuntimeException('Unable to create inventory listing.');
                }
            }

            $transaction->commit();

            return $listing;
        } catch (\Throwable $exception) {
            $transaction->rollBack();

            throw $exception;
        }
    }
}
