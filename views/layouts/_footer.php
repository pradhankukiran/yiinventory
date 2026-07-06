<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-3 app-footer">
    <div class="container">
        <div class="row text-muted">
            <div class="col-md-6 text-center text-md-left">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></div>
            <div class="col-md-6 text-center text-md-right">
                <a href="https://www.yiiframework.com/" rel="external" class="text-muted">
                    Built with Yii 2 and Bootstrap 4
                </a>
            </div>
        </div>
    </div>
</footer>
