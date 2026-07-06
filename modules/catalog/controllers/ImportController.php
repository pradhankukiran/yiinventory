<?php

declare(strict_types=1);

namespace app\modules\catalog\controllers;

use app\modules\catalog\models\CatalogImportEvent;
use app\modules\catalog\models\CatalogLookupForm;
use app\modules\catalog\services\CatalogPersistenceService;
use app\modules\catalog\services\CatalogLookupService;
use app\modules\catalog\services\CatalogLookupServiceFactory;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ImportController extends Controller
{
    public function actionIndex(): string
    {
        $form = new CatalogLookupForm();
        $results = [];

        if ($form->load(Yii::$app->request->get()) && $form->validate()) {
            $results = $this->lookupService()->lookup($form->normalizedIdentifier(), $form->source);
            CatalogImportEvent::record(
                $form->normalizedIdentifier(),
                $form->source,
                $results === [] ? 'not_found' : 'matched',
                count($results)
            );
        }

        return $this->render('index', [
            'form' => $form,
            'results' => $results,
            'adapters' => $this->lookupService()->adapters(),
        ]);
    }

    public function actionSave(string $source, string $identifier): Response
    {
        $results = $this->lookupService()->lookup($identifier, $source);
        $result = $results[0] ?? null;

        if ($result === null) {
            throw new NotFoundHttpException('The selected source result is no longer available.');
        }

        $listing = (new CatalogPersistenceService())->saveImportedResult($result);
        CatalogImportEvent::record($identifier, $source, 'saved', 1, 'Saved as listing ' . $listing->sku);
        Yii::$app->session->setFlash('success', 'Imported product saved as draft inventory item ' . $listing->sku . '.');

        return $this->redirect(['/site/index']);
    }

    private function lookupService(): CatalogLookupService
    {
        return (new CatalogLookupServiceFactory())->create();
    }
}
