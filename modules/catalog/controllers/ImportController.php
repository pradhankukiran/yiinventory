<?php

declare(strict_types=1);

namespace app\modules\catalog\controllers;

use app\modules\catalog\adapters\OpenFactsAdapter;
use app\modules\catalog\adapters\OpenLibraryAdapter;
use app\modules\catalog\adapters\UpcItemDbAdapter;
use app\modules\catalog\models\CatalogLookupForm;
use app\modules\catalog\services\CatalogLookupService;
use GuzzleHttp\Client;
use Yii;
use yii\web\Controller;

class ImportController extends Controller
{
    public function actionIndex(): string
    {
        $form = new CatalogLookupForm();
        $results = [];

        if ($form->load(Yii::$app->request->get()) && $form->validate()) {
            $results = $this->lookupService()->lookup($form->normalizedIdentifier(), $form->source);
        }

        return $this->render('index', [
            'form' => $form,
            'results' => $results,
            'adapters' => $this->lookupService()->adapters(),
        ]);
    }

    private function lookupService(): CatalogLookupService
    {
        $client = new Client();

        return new CatalogLookupService([
            new OpenFactsAdapter($client, 'open-food-facts', 'Open Food Facts', 'https://world.openfoodfacts.org'),
            new OpenFactsAdapter($client, 'open-products-facts', 'Open Products Facts', 'https://world.openproductsfacts.org'),
            new OpenFactsAdapter($client, 'open-beauty-facts', 'Open Beauty Facts', 'https://world.openbeautyfacts.org'),
            new OpenFactsAdapter($client, 'open-pet-food-facts', 'Open Pet Food Facts', 'https://world.openpetfoodfacts.org'),
            new UpcItemDbAdapter($client),
            new OpenLibraryAdapter($client),
        ]);
    }
}
