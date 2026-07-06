<?php

declare(strict_types=1);

namespace app\modules\catalog\models;

use yii\base\Model;

class CatalogLookupForm extends Model
{
    public string $identifier = '';
    public string $source = 'auto';

    public function rules(): array
    {
        return [
            [['identifier', 'source'], 'trim'],
            [['identifier', 'source'], 'required'],
            ['identifier', 'match', 'pattern' => '/^[0-9Xx-]{8,20}$/'],
            ['source', 'in', 'range' => [
                'auto',
                'open-food-facts',
                'open-products-facts',
                'open-beauty-facts',
                'open-pet-food-facts',
                'upcitemdb',
                'open-library',
            ]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'identifier' => 'Barcode or ISBN',
            'source' => 'Source',
        ];
    }

    public function normalizedIdentifier(): string
    {
        return strtoupper(str_replace('-', '', $this->identifier));
    }
}
