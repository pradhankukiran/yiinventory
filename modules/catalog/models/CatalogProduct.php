<?php

declare(strict_types=1);

namespace app\modules\catalog\models;

use app\modules\catalog\dto\CatalogSourceResult;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $source_key
 * @property string $source_label
 * @property string $identifier
 * @property string|null $name
 * @property string|null $brand
 * @property string|null $category
 * @property string|null $description
 * @property string|null $image_url
 * @property string|null $attributes_json
 * @property string $confidence
 * @property int $created_at
 * @property int $updated_at
 */
class CatalogProduct extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%catalog_product}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['source_key', 'source_label', 'identifier'], 'required'],
            [['description', 'image_url', 'attributes_json'], 'string'],
            [['confidence'], 'number'],
            [['source_key'], 'string', 'max' => 64],
            [['source_label'], 'string', 'max' => 120],
            [['identifier'], 'string', 'max' => 32],
            [['name', 'brand', 'category'], 'string', 'max' => 255],
            [['source_key', 'identifier'], 'unique', 'targetAttribute' => ['source_key', 'identifier']],
        ];
    }

    public static function fromSourceResult(CatalogSourceResult $result): self
    {
        $product = self::findOne([
            'source_key' => $result->sourceKey,
            'identifier' => $result->identifier,
        ]) ?? new self();

        $product->source_key = $result->sourceKey;
        $product->source_label = $result->sourceLabel;
        $product->identifier = $result->identifier;
        $product->name = $result->name;
        $product->brand = $result->brand;
        $product->category = $result->category;
        $product->description = $result->description;
        $product->image_url = $result->imageUrl;
        $product->confidence = (string) $result->confidence;
        $product->setDecodedAttributes($result->attributes);

        return $product;
    }

    public function getListing(): ActiveQuery
    {
        return $this->hasOne(InventoryListing::class, ['catalog_product_id' => 'id']);
    }

    public function listingRecord(): ?InventoryListing
    {
        $listing = $this->getListing()->one();

        return $listing instanceof InventoryListing ? $listing : null;
    }

    public function decodedAttributes(): array
    {
        if ($this->attributes_json === null || $this->attributes_json === '') {
            return [];
        }

        $decoded = json_decode($this->attributes_json, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function setDecodedAttributes(array $attributes): void
    {
        $this->attributes_json = json_encode($attributes, JSON_THROW_ON_ERROR);
    }
}
