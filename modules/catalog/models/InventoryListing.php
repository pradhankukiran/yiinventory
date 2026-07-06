<?php

declare(strict_types=1);

namespace app\modules\catalog\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;
use yii\helpers\Inflector;

/**
 * @property int $id
 * @property int $catalog_product_id
 * @property string $sku
 * @property string $local_title
 * @property string|null $local_description
 * @property int $price_cents
 * @property string $currency
 * @property int $stock_quantity
 * @property bool|int $pickup_available
 * @property int|null $delivery_radius_km
 * @property string $seo_slug
 * @property string|null $seo_title
 * @property string|null $seo_description
 * @property string $status
 * @property int $created_at
 * @property int $updated_at
 * @property int|null $published_at
 */
class InventoryListing extends ActiveRecord
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING = 'pending';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_REJECTED = 'rejected';

    public static function tableName(): string
    {
        return '{{%inventory_listing}}';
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
            [['catalog_product_id', 'sku', 'local_title', 'seo_slug'], 'required'],
            [['catalog_product_id', 'price_cents', 'stock_quantity', 'delivery_radius_km', 'published_at'], 'integer'],
            [['local_description'], 'string'],
            [['pickup_available'], 'boolean'],
            [['sku'], 'string', 'max' => 80],
            [['local_title', 'seo_title'], 'string', 'max' => 255],
            [['currency'], 'string', 'length' => 3],
            [['seo_slug'], 'string', 'max' => 180],
            [['seo_description'], 'string', 'max' => 500],
            [['status'], 'in', 'range' => array_keys(self::statusLabels())],
            [['sku'], 'unique'],
            [['seo_slug'], 'unique'],
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_DRAFT => 'Draft',
            self::STATUS_PENDING => 'Pending review',
            self::STATUS_PUBLISHED => 'Published',
            self::STATUS_REJECTED => 'Rejected',
        ];
    }

    public static function createForProduct(CatalogProduct $product): self
    {
        $listing = new self();
        $listing->catalog_product_id = (int) $product->id;
        $listing->sku = self::buildSku($product);
        $listing->local_title = $product->name ?: 'Imported product';
        $listing->local_description = $product->description;
        $listing->currency = 'USD';
        $listing->stock_quantity = 0;
        $listing->pickup_available = true;
        $listing->seo_slug = self::uniqueSlug($listing->local_title);
        $listing->seo_title = $listing->local_title;
        $listing->seo_description = self::summarize($product->description);
        $listing->status = self::STATUS_DRAFT;

        return $listing;
    }

    public function getProduct(): ActiveQuery
    {
        return $this->hasOne(CatalogProduct::class, ['id' => 'catalog_product_id']);
    }

    public function productRecord(): ?CatalogProduct
    {
        $product = $this->getProduct()->one();

        return $product instanceof CatalogProduct ? $product : null;
    }

    public function publish(): void
    {
        $this->status = self::STATUS_PUBLISHED;
        $this->published_at = time();
    }

    public function priceDollars(): string
    {
        return number_format($this->price_cents / 100, 2);
    }

    public function setPriceDollars(string $price): void
    {
        $this->price_cents = (int) round(((float) $price) * 100);
    }

    private static function buildSku(CatalogProduct $product): string
    {
        $prefix = strtoupper(substr(preg_replace('/[^a-z0-9]/i', '', $product->source_key), 0, 4));
        $identifier = strtoupper(substr(preg_replace('/[^a-z0-9]/i', '', $product->identifier), -8));

        return $prefix . '-' . $identifier;
    }

    private static function uniqueSlug(string $title): string
    {
        $base = Inflector::slug($title) ?: 'imported-product';
        $slug = $base;
        $suffix = 2;

        while (self::find()->where(['seo_slug' => $slug])->exists()) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    private static function summarize(?string $description): ?string
    {
        if ($description === null || trim($description) === '') {
            return null;
        }

        return mb_substr(trim($description), 0, 240);
    }
}
