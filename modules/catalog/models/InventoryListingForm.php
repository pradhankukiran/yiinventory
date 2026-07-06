<?php

declare(strict_types=1);

namespace app\modules\catalog\models;

use yii\base\Model;

class InventoryListingForm extends Model
{
    public string $local_title = '';
    public ?string $local_description = null;
    public string $price = '0.00';
    public int $stock_quantity = 0;
    public bool $pickup_available = true;
    public ?int $delivery_radius_km = null;
    public string $seo_slug = '';
    public ?string $seo_title = null;
    public ?string $seo_description = null;

    public function __construct(private readonly InventoryListing $listing, $config = [])
    {
        parent::__construct($config);
        $this->local_title = $listing->local_title;
        $this->local_description = $listing->local_description;
        $this->price = $listing->priceDollars();
        $this->stock_quantity = (int) $listing->stock_quantity;
        $this->pickup_available = (bool) $listing->pickup_available;
        $this->delivery_radius_km = $listing->delivery_radius_km === null ? null : (int) $listing->delivery_radius_km;
        $this->seo_slug = $listing->seo_slug;
        $this->seo_title = $listing->seo_title;
        $this->seo_description = $listing->seo_description;
    }

    public function rules(): array
    {
        return [
            [['local_title', 'price', 'stock_quantity', 'seo_slug'], 'required'],
            [['local_description'], 'string'],
            [['stock_quantity', 'delivery_radius_km'], 'integer', 'min' => 0],
            [['pickup_available'], 'boolean'],
            [['price'], 'match', 'pattern' => '/^\d+(\.\d{1,2})?$/'],
            [['local_title', 'seo_title'], 'string', 'max' => 255],
            [['seo_slug'], 'match', 'pattern' => '/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            [['seo_slug'], 'string', 'max' => 180],
            [['seo_description'], 'string', 'max' => 500],
            ['seo_slug', 'validateUniqueSlug'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'local_title' => 'Listing title',
            'local_description' => 'Local description',
            'price' => 'Price',
            'stock_quantity' => 'Stock',
            'pickup_available' => 'Pickup available',
            'delivery_radius_km' => 'Delivery radius km',
            'seo_slug' => 'SEO slug',
            'seo_title' => 'SEO title',
            'seo_description' => 'SEO description',
        ];
    }

    public function validateUniqueSlug(string $attribute): void
    {
        $exists = InventoryListing::find()
            ->where(['seo_slug' => $this->$attribute])
            ->andWhere(['<>', 'id', $this->listing->id])
            ->exists();

        if ($exists) {
            $this->addError($attribute, 'This slug is already used by another listing.');
        }
    }

    public function apply(): void
    {
        $this->listing->local_title = $this->local_title;
        $this->listing->local_description = $this->local_description;
        $this->listing->setPriceDollars($this->price);
        $this->listing->stock_quantity = $this->stock_quantity;
        $this->listing->pickup_available = $this->pickup_available;
        $this->listing->delivery_radius_km = $this->delivery_radius_km;
        $this->listing->seo_slug = $this->seo_slug;
        $this->listing->seo_title = $this->seo_title;
        $this->listing->seo_description = $this->seo_description;
    }
}
