<?php

/** @var app\modules\catalog\contracts\CatalogSourceAdapter[] $adapters */
/** @var app\modules\catalog\models\CatalogLookupForm $form */
/** @var app\modules\catalog\dto\CatalogSourceResult[] $results */
/** @var yii\web\View $this */

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$this->title = 'Import Product';
$this->params['breadcrumbs'][] = $this->title;

$sourceItems = ['auto' => 'Auto-detect'];
foreach ($adapters as $adapter) {
    $sourceItems[$adapter->key()] = $adapter->label();
}
?>
<div class="catalog-import">
    <section class="workspace-section">
        <div class="section-heading">
            <div>
                <p class="app-eyebrow">Product lookup</p>
                <h1>Import a barcode or ISBN.</h1>
            </div>
            <span class="text-muted">Phase 1</span>
        </div>

        <?php $activeForm = ActiveForm::begin([
            'method' => 'get',
            'action' => ['index'],
            'options' => ['class' => 'lookup-form'],
        ]); ?>

        <div class="row">
            <div class="col-md-5">
                <?= $activeForm->field($form, 'identifier')->textInput([
                    'placeholder' => '3017624010701 or 9780140328721',
                    'autofocus' => true,
                ]) ?>
            </div>
            <div class="col-md-4">
                <?= $activeForm->field($form, 'source')->dropDownList($sourceItems) ?>
            </div>
            <div class="col-md-3 lookup-submit">
                <?= Html::submitButton('Lookup', ['class' => 'btn btn-primary btn-block']) ?>
            </div>
        </div>

        <?php ActiveForm::end(); ?>
    </section>

    <?php if ($form->identifier !== '' && !$form->hasErrors()): ?>
        <section class="workspace-section mt-3">
            <div class="section-heading">
                <div>
                    <p class="app-eyebrow">Normalized matches</p>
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
                    <div class="col-lg-6 mb-3">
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
                                    <dt>Description</dt>
                                    <dd><?= Html::encode($result->description ?? 'No description returned') ?></dd>
                                </dl>
                                <?= Html::beginForm([
                                    'save',
                                    'source' => $result->sourceKey,
                                    'identifier' => $result->identifier,
                                ], 'post') ?>
                                    <?= Html::submitButton('Save as draft listing', ['class' => 'btn btn-sm btn-primary']) ?>
                                <?= Html::endForm() ?>
                            </div>
                        </article>
                    </div>
                <?php endforeach ?>
            </div>
        </section>
    <?php endif ?>
</div>
