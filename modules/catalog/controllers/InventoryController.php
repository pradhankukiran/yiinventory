<?php

declare(strict_types=1);

namespace app\modules\catalog\controllers;

use app\modules\catalog\models\InventoryListing;
use app\modules\catalog\models\InventoryListingForm;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class InventoryController extends Controller
{
    public function actionIndex(?string $status = null): string
    {
        $query = InventoryListing::find()
            ->with('product')
            ->orderBy(['updated_at' => SORT_DESC]);

        if ($status !== null && isset(InventoryListing::statusLabels()[$status])) {
            $query->andWhere(['status' => $status]);
        }

        return $this->render('index', [
            'listings' => $query->all(),
            'status' => $status,
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $listing = $this->findListing($id);
        $form = new InventoryListingForm($listing);

        if ($form->load(Yii::$app->request->post()) && $form->validate()) {
            $form->apply();

            if ($listing->save()) {
                Yii::$app->session->setFlash('success', 'Inventory listing saved.');

                return $this->redirect(['update', 'id' => $listing->id]);
            }
        }

        return $this->render('update', [
            'listing' => $listing,
            'form' => $form,
        ]);
    }

    public function actionSubmit(int $id): Response
    {
        $listing = $this->findListing($id);
        $listing->status = InventoryListing::STATUS_PENDING;
        $listing->save(false);
        Yii::$app->session->setFlash('success', 'Listing submitted for review.');

        return $this->redirect(['update', 'id' => $listing->id]);
    }

    public function actionPublish(int $id): Response
    {
        $listing = $this->findListing($id);
        $listing->publish();
        $listing->save(false);
        Yii::$app->session->setFlash('success', 'Listing published.');

        return $this->redirect(['update', 'id' => $listing->id]);
    }

    public function actionReject(int $id): Response
    {
        $listing = $this->findListing($id);
        $listing->status = InventoryListing::STATUS_REJECTED;
        $listing->save(false);
        Yii::$app->session->setFlash('warning', 'Listing rejected.');

        return $this->redirect(['update', 'id' => $listing->id]);
    }

    private function findListing(int $id): InventoryListing
    {
        $listing = InventoryListing::find()->with('product')->where(['id' => $id])->one();

        if (!$listing instanceof InventoryListing) {
            throw new NotFoundHttpException('Inventory listing not found.');
        }

        return $listing;
    }
}
