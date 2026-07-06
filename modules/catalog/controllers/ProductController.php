<?php

declare(strict_types=1);

namespace app\modules\catalog\controllers;

use app\modules\catalog\models\InventoryListing;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ProductController extends Controller
{
    public function actionView(string $slug): string
    {
        $listing = InventoryListing::find()
            ->with('product')
            ->where([
                'seo_slug' => $slug,
                'status' => InventoryListing::STATUS_PUBLISHED,
            ])
            ->one();

        if (!$listing instanceof InventoryListing) {
            throw new NotFoundHttpException('Published product not found.');
        }

        return $this->render('view', ['listing' => $listing]);
    }
}
