<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Yiinventory';
$this->params['meta_description'] = 'Yiinventory imports public product data and turns it into local commerce inventory.';
$this->params['meta_keywords'] = 'yii, yii2, inventory, catalog, product ingestion, ecommerce';

$sources = [
    ['name' => 'Open Food Facts', 'kind' => 'Food', 'status' => 'Ready'],
    ['name' => 'Open Products Facts', 'kind' => 'General goods', 'status' => 'Ready'],
    ['name' => 'Open Beauty Facts', 'kind' => 'Cosmetics', 'status' => 'Ready'],
    ['name' => 'Open Pet Food Facts', 'kind' => 'Pet food', 'status' => 'Ready'],
    ['name' => 'UPCitemdb', 'kind' => 'UPC fallback', 'status' => 'Planned'],
    ['name' => 'Open Library', 'kind' => 'Books', 'status' => 'Ready'],
];
?>
<div class="site-index">
    <section class="app-hero">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <p class="app-eyebrow">Yii commerce catalog operations</p>
                <h1>Multi-source product ingestion for local inventory.</h1>
                <p class="app-hero-copy">
                    Yiinventory lets sellers import product facts from public catalogs, normalize the data,
                    add local stock and pricing, then publish clean inventory listings.
                </p>
                <div class="app-hero-actions">
                    <?= Html::a('Start an import', ['/catalog/import/index'], ['class' => 'btn btn-primary btn-lg']) ?>
                    <?= Html::a('Review inventory', ['/catalog/inventory/index'], ['class' => 'btn btn-outline-secondary btn-lg']) ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="import-panel">
                    <div class="import-panel-header">
                        <span>Lookup</span>
                        <span class="badge badge-success">normalized</span>
                    </div>
                    <div class="lookup-box">
                        <span class="lookup-label">Barcode / ISBN</span>
                        <strong>3017624010701</strong>
                    </div>
                    <div class="lookup-flow">
                        <span>API sources</span>
                        <span>Clean product record</span>
                        <span>Sellable local listing</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="row metric-row">
        <div class="col-md-4">
            <div class="metric-tile">
                <span class="metric-label">Source adapters</span>
                <strong>6</strong>
                <span>Food, products, beauty, pets, UPC, books</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-tile">
                <span class="metric-label">Workflow</span>
                <strong>Import -> Enrich -> Publish</strong>
                <span>Seller and admin review states</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="metric-tile">
                <span class="metric-label">Stack</span>
                <strong>Yii 2 + Bootstrap 4</strong>
                <span>Server-rendered, deployable on Railway</span>
            </div>
        </div>
    </section>

    <section class="workspace-section">
        <div class="section-heading">
            <div>
                <p class="app-eyebrow">Public source coverage</p>
                <h2>One catalog model over messy product APIs.</h2>
            </div>
            <span class="text-muted">Phase 1 shell</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover source-table">
                <thead>
                    <tr>
                        <th>Source</th>
                        <th>Best for</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sources as $source): ?>
                        <tr>
                            <td><?= Html::encode($source['name']) ?></td>
                            <td><?= Html::encode($source['kind']) ?></td>
                            <td>
                                <span class="badge <?= $source['status'] === 'Ready' ? 'badge-success' : 'badge-secondary' ?>">
                                    <?= Html::encode($source['status']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
