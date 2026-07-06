<?php

declare(strict_types=1);

namespace app\controllers;

use Yii;
use app\modules\catalog\models\CatalogImportEvent;
use app\modules\catalog\models\CatalogLookupForm;
use app\modules\catalog\models\InventoryListing;
use app\modules\catalog\services\CatalogLookupServiceFactory;
use app\models\ContactForm;
use yii\captcha\CaptchaAction;
use yii\db\Exception as DbException;
use yii\mail\MailerInterface;
use yii\web\Controller;
use yii\web\ErrorAction;
use yii\web\Response;

class SiteController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly MailerInterface $mailer,
        $config = [],
    ) {
        parent::__construct($id, $module, $config);
    }

    /**
     * {@inheritdoc}
     */
    public function actions(): array
    {
        return [
            'error' => [
                'class' => ErrorAction::class,
            ],
            'captcha' => [
                'class' => CaptchaAction::class,
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
                'transparent' => true,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(): string
    {
        $lookupService = (new CatalogLookupServiceFactory())->create();
        $form = new CatalogLookupForm();
        $results = [];

        if ($form->load(Yii::$app->request->get()) && $form->validate()) {
            $results = $lookupService->lookup($form->normalizedIdentifier(), $form->source);
            CatalogImportEvent::record(
                $form->normalizedIdentifier(),
                $form->source,
                $results === [] ? 'not_found' : 'matched',
                count($results)
            );
        }

        return $this->render('index', [
            'adapters' => $lookupService->adapters(),
            'form' => $form,
            'listings' => $this->inventoryListings(),
            'results' => $results,
        ]);
    }

    private function inventoryListings(): array
    {
        if (Yii::$app->db->schema->getTableSchema(InventoryListing::tableName(), true) === null) {
            return [];
        }

        try {
            return InventoryListing::find()->with('product')->orderBy(['updated_at' => SORT_DESC])->all();
        } catch (DbException) {
            return [];
        }
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact(): Response|string
    {
        $model = new ContactForm();

        $contact = $model->load($this->request->post()) && $model->contact(
            $this->mailer,
            Yii::$app->params['adminEmail'],
            Yii::$app->params['senderEmail'],
            Yii::$app->params['senderName'],
        );

        if ($contact) {
            Yii::$app->session->setFlash(
                'success',
                'Thank you for contacting us. We will respond to you as soon as possible.',
            );

            return $this->refresh();
        }

        return $this->render('contact', ['model' => $model]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout(): string
    {
        return $this->render('about');
    }
}
