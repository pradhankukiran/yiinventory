<?php

/** @var app\modules\catalog\models\InventoryListing $listing */
/** @var app\modules\catalog\models\InventoryListingForm $form */
/** @var yii\web\View $this */

use app\modules\catalog\models\InventoryListing;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = 'Edit Listing';
$this->params['breadcrumbs'][] = ['label' => 'Inventory', 'url' => ['index']];
$this->params['breadcrumbs'][] = $listing->sku;
$product = $listing->productRecord();
?>
<div class="inventory-update">
    <section class="workspace-section">
        <div class="section-heading">
            <div>
                <p class="app-eyebrow">Inventory item</p>
                <h1><?= Html::encode($listing->local_title) ?></h1>
            </div>
            <span class="badge badge-secondary"><?= Html::encode(InventoryListing::statusLabels()[$listing->status] ?? $listing->status) ?></span>
        </div>

        <div class="row">
            <div class="col-lg-4">
                <div class="source-summary">
                    <div class="result-media">
                        <?php if ($product?->image_url): ?>
                            <?= Html::img($product->image_url, ['alt' => '']) ?>
                        <?php else: ?>
                            <span>No image</span>
                        <?php endif ?>
                    </div>
                    <dl>
                        <dt>Imported name</dt>
                        <dd><?= Html::encode($product === null ? 'Unknown' : $product->name) ?></dd>
                        <dt>Brand / author</dt>
                        <dd><?= Html::encode($product === null ? 'Unknown' : $product->brand) ?></dd>
                        <dt>Source</dt>
                        <dd><?= Html::encode($product === null ? 'Unknown' : $product->source_label) ?></dd>
                        <dt>Identifier</dt>
                        <dd><?= Html::encode($product === null ? '' : $product->identifier) ?></dd>
                    </dl>
                </div>
            </div>
            <div class="col-lg-8">
                <?php $activeForm = ActiveForm::begin(); ?>
                    <div class="row">
                        <div class="col-md-8">
                            <?= $activeForm->field($form, 'local_title')->textInput() ?>
                        </div>
                        <div class="col-md-4">
                            <?= $activeForm->field($form, 'price')->textInput(['placeholder' => '12.99']) ?>
                        </div>
                    </div>

                    <?= $activeForm->field($form, 'local_description')->textarea(['rows' => 4]) ?>

                    <div class="row">
                        <div class="col-md-4">
                            <?= $activeForm->field($form, 'stock_quantity')->input('number', ['min' => 0]) ?>
                        </div>
                        <div class="col-md-4">
                            <?= $activeForm->field($form, 'delivery_radius_km')->input('number', ['min' => 0]) ?>
                        </div>
                        <div class="col-md-4 checkbox-column">
                            <?= $activeForm->field($form, 'pickup_available')->checkbox() ?>
                        </div>
                    </div>

                    <hr>

                    <?= $activeForm->field($form, 'seo_slug')->textInput() ?>
                    <?= $activeForm->field($form, 'seo_title')->textInput() ?>
                    <?= $activeForm->field($form, 'seo_description')->textarea(['rows' => 2]) ?>

                    <div class="form-actions">
                        <?= Html::submitButton('Save listing', ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('Back to inventory', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
                    </div>
                <?php ActiveForm::end(); ?>

                <div class="workflow-actions">
                    <?= Html::beginForm(['submit', 'id' => $listing->id], 'post') ?>
                        <?= Html::submitButton('Submit for review', ['class' => 'btn btn-outline-primary']) ?>
                    <?= Html::endForm() ?>
                    <?= Html::beginForm(['publish', 'id' => $listing->id], 'post') ?>
                        <?= Html::submitButton('Publish', ['class' => 'btn btn-success']) ?>
                    <?= Html::endForm() ?>
                    <?= Html::beginForm(['reject', 'id' => $listing->id], 'post') ?>
                        <?= Html::submitButton('Reject', ['class' => 'btn btn-outline-danger']) ?>
                    <?= Html::endForm() ?>
                    <?php if ($listing->status === InventoryListing::STATUS_PUBLISHED): ?>
                        <?= Html::a('Open public page', ['/catalog/product/view', 'slug' => $listing->seo_slug], [
                            'class' => 'btn btn-outline-secondary',
                            'target' => '_blank',
                            'rel' => 'noopener',
                        ]) ?>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </section>
</div>
