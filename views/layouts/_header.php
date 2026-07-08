<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
$items = [
    [
        'label' => 'Dashboard',
        'url' => ['/site/index'],
    ],
    [
        'label' => 'Inventory',
        'url' => ['/catalog/inventory/index'],
    ],
];

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => Yii::$app->name,
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-dark app-navbar fixed-top']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav mr-auto'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
