<?php

/** @var app\modules\catalog\contracts\CatalogSourceAdapter[] $adapters */
/** @var app\modules\catalog\dto\CatalogSourceResult[] $results */
/** @var app\modules\catalog\models\CatalogLookupForm $form */
/** @var app\modules\catalog\models\InventoryListing[] $listings */
/** @var yii\web\View $this */

use app\modules\catalog\models\InventoryListing;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = 'Yiinventory';
$this->params['meta_description'] = 'Yiinventory imports public product data and turns it into local commerce inventory.';
$this->params['meta_keywords'] = 'yii, yii2, inventory, catalog, product ingestion, ecommerce';

$sourceItems = ['auto' => 'Auto-detect'];
foreach ($adapters as $adapter) {
    $sourceItems[$adapter->key()] = $adapter->label();
}
$statusLabels = InventoryListing::statusLabels();
?>
<div class="site-index">
    <section class="workspace-section dashboard-lookup">
        <div class="section-heading">
            <div>
                <p class="app-eyebrow">Yiinventory</p>
                <h1>Import products and manage inventory.</h1>
            </div>
            <span class="text-muted">Barcode / ISBN lookup</span>
        </div>

        <?php $activeForm = ActiveForm::begin([
            'method' => 'get',
            'action' => ['/site/index'],
            'options' => ['class' => 'lookup-form'],
        ]); ?>

        <div class="row">
            <div class="col-lg-6">
                <?= $activeForm->field($form, 'identifier')->textInput([
                    'placeholder' => '3017624010701 or 9780140328721',
                    'autofocus' => true,
                ]) ?>
            </div>
            <div class="col-lg-4">
                <?= $activeForm->field($form, 'source')->dropDownList($sourceItems) ?>
            </div>
            <div class="col-lg-2 lookup-submit">
                <?= Html::submitButton('Lookup', ['class' => 'btn btn-primary btn-block']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </section>

    <?php if ($form->identifier !== '' && !$form->hasErrors()): ?>
        <section class="workspace-section mt-3">
            <div class="section-heading">
                <div>
                    <p class="app-eyebrow">Matches</p>
                    <h2><?= count($results) ?> result<?= count($results) === 1 ? '' : 's' ?></h2>
                </div>
                <span class="text-muted"><?= Html::encode($form->normalizedIdentifier()) ?></span>
            </div>

            <?php if ($results === []): ?>
                <div class="empty-state">
                    No public catalog result was found for this identifier.
                </div>
            <?php endif ?>

            <div class="row">
                <?php foreach ($results as $result): ?>
                    <div class="col-xl-4 col-lg-6 mb-3">
                        <article class="result-card">
                            <div class="result-media">
                                <?php if ($result->imageUrl !== null): ?>
                                    <?= Html::img($result->imageUrl, ['alt' => '', 'loading' => 'lazy']) ?>
                                <?php else: ?>
                                    <span>No image</span>
                                <?php endif ?>
                            </div>
                            <div class="result-body">
                                <div class="result-header">
                                    <span class="badge badge-info"><?= Html::encode($result->sourceLabel) ?></span>
                                    <span class="text-muted"><?= (int) round($result->confidence * 100) ?>%</span>
                                </div>
                                <h3><?= Html::encode($result->name ?? 'Unnamed product') ?></h3>
                                <dl>
                                    <dt>Brand / author</dt>
                                    <dd><?= Html::encode($result->brand ?? 'Unknown') ?></dd>
                                    <dt>Category</dt>
                                    <dd><?= Html::encode($result->category ?? 'Uncategorized') ?></dd>
                                </dl>
                                <?= Html::beginForm([
                                    '/catalog/import/save',
                                    'source' => $result->sourceKey,
                                    'identifier' => $result->identifier,
                                ], 'post') ?>
                                    <?= Html::submitButton('Save draft', ['class' => 'btn btn-sm btn-primary']) ?>
                                <?= Html::endForm() ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach ?>
            </div>
        </section>
    <?php endif ?>

    <section class="workspace-section mt-3">
        <div class="section-heading">
            <div>
                <p class="app-eyebrow">Inventory</p>
                <h2>Listings</h2>
            </div>
            <span class="text-muted"><?= count($listings) ?> item<?= count($listings) === 1 ? '' : 's' ?></span>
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
                                    <?= Html::a('Edit', ['/catalog/inventory/update', 'id' => $listing->id], ['class' => 'btn btn-sm btn-outline-secondary']) ?>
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
