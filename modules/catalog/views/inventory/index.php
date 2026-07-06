<?php

/** @var app\modules\catalog\models\InventoryListing[] $listings */
/** @var string|null $status */
/** @var yii\web\View $this */

use app\modules\catalog\models\InventoryListing;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Inventory';
$this->params['breadcrumbs'][] = $this->title;

$statusLabels = InventoryListing::statusLabels();
?>
<div class="inventory-index">
    <section class="workspace-section">
        <div class="section-heading">
            <div>
                <p class="app-eyebrow">Seller workspace</p>
                <h1>Inventory listings</h1>
            </div>
            <?= Html::a('Import product', ['/catalog/import/index'], ['class' => 'btn btn-primary']) ?>
        </div>

        <div class="status-tabs">
            <?= Html::a('All', ['index'], ['class' => $status === null ? 'active' : '']) ?>
            <?php foreach ($statusLabels as $key => $label): ?>
                <?= Html::a(Html::encode($label), ['index', 'status' => $key], ['class' => $status === $key ? 'active' : '']) ?>
            <?php endforeach ?>
        </div>

        <?php if ($listings === []): ?>
            <div class="empty-state">
                No inventory listings yet. Import a product to create the first draft listing.
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover inventory-table">
                    <thead>
                        <tr>
                            <th>Listing</th>
                            <th>Source</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listings as $listing): ?>
                            <?php $product = $listing->productRecord(); ?>
                            <tr>
                                <td>
                                    <strong><?= Html::encode($listing->local_title) ?></strong>
                                    <span><?= Html::encode($listing->sku) ?></span>
                                </td>
                                <td><?= Html::encode($product === null ? 'Unknown' : $product->source_label) ?></td>
                                <td><?= Html::encode($listing->currency) ?> <?= Html::encode($listing->priceDollars()) ?></td>
                                <td><?= Html::encode((string) $listing->stock_quantity) ?></td>
                                <td><span class="badge badge-secondary"><?= Html::encode($statusLabels[$listing->status] ?? $listing->status) ?></span></td>
                                <td class="text-right">
                                    <?= Html::a('Edit', ['update', 'id' => $listing->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
                                    <?php if ($listing->status === InventoryListing::STATUS_PUBLISHED): ?>
                                        <?= Html::a('Public page', ['/catalog/product/view', 'slug' => $listing->seo_slug], [
                                            'class' => 'btn btn-sm btn-outline-primary',
                                            'target' => '_blank',
                                            'rel' => 'noopener',
                                        ]) ?>
                                    <?php endif ?>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>
    </section>
</div>
