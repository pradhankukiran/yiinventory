<?php

/** @var app\modules\catalog\models\InventoryListing $listing */
/** @var yii\web\View $this */

use yii\helpers\Html;

$product = $listing->productRecord();
$this->title = $listing->seo_title ?: $listing->local_title;
$this->params['meta_description'] = $listing->seo_description ?: $listing->local_description;
?>
<div class="public-product">
    <section class="product-hero">
        <div class="row">
            <div class="col-md-5">
                <div class="public-product-media">
                    <?php if ($product?->image_url): ?>
                        <?= Html::img($product->image_url, ['alt' => Html::encode($listing->local_title)]) ?>
                    <?php else: ?>
                        <span>No image</span>
                    <?php endif ?>
                </div>
            </div>
            <div class="col-md-7">
                <p class="app-eyebrow"><?= Html::encode($product === null ? 'Imported product' : $product->source_label) ?></p>
                <h1><?= Html::encode($listing->local_title) ?></h1>
                <p class="public-description"><?= Html::encode($listing->local_description ?: $product?->description ?: '') ?></p>
                <div class="public-price"><?= Html::encode($listing->currency) ?> <?= Html::encode($listing->priceDollars()) ?></div>
                <dl class="public-facts">
                    <dt>Stock</dt>
                    <dd><?= Html::encode((string) $listing->stock_quantity) ?> available</dd>
                    <dt>Pickup</dt>
                    <dd><?= $listing->pickup_available ? 'Available' : 'Not available' ?></dd>
                    <dt>Delivery radius</dt>
                    <dd><?= $listing->delivery_radius_km === null ? 'Not set' : Html::encode((string) $listing->delivery_radius_km) . ' km' ?></dd>
                </dl>
            </div>
        </div>
    </section>
</div>
