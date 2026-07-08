<?php

declare(strict_types=1);

namespace app\commands;

use yii\console\Controller;
use yii\console\ExitCode;
use app\modules\catalog\models\CatalogProduct;
use app\modules\catalog\models\InventoryListing;
use Yii;

class SeedController extends Controller
{
    /**
     * Seeds 50+ realistic catalog products and inventory listings spanning 3 years.
     * @return int Exit code
     */
    public function actionIndex(): int
    {
        $db = Yii::$app->db;
        $transaction = $db->beginTransaction();

        try {
            // Clear existing listings/products to avoid duplication or constraint errors
            $db->createCommand('DELETE FROM ' . InventoryListing::tableName())->execute();
            $db->createCommand('DELETE FROM ' . CatalogProduct::tableName())->execute();
            
            // Define timestamps
            $now = time();
            $oneDay = 86400;
            $oneYear = 365 * $oneDay;

            $categories = [
                'Books' => [
                    'brands' => ['George Orwell', 'J.K. Rowling', 'J.R.R. Tolkien', 'Roald Dahl', 'Stephen King', 'Jane Austen', 'Mark Twain', 'F. Scott Fitzgerald'],
                    'items' => [
                        'Matilda', 'The Hobbit', 'Harry Potter and the Sorcerer\'s Stone', '1984', 'Animal Farm', 
                        'The Great Gatsby', 'To Kill a Mockingbird', 'The Shining', 'Pride and Prejudice', 'Fahrenheit 451',
                        'Moby Dick', 'The Catcher in the Rye', 'Brave New World', 'The Lord of the Rings', 'The Odyssey'
                    ],
                    'desc' => 'Softcover edition. Classic and engaging story from a renowned author.',
                    'source_key' => 'open-library',
                    'source_label' => 'Open Library'
                ],
                'Snacks' => [
                    'brands' => ['Clif Bar', 'Ferrero', 'Lays', 'Doritos', 'Oreo', 'Pringles', 'KIND'],
                    'items' => [
                        'Chocolate Chip Energy Bar', 'Nutella Hazelnut Spread', 'Classic Potato Chips', 
                        'Nacho Cheese Tortilla Chips', 'Double Stuf Chocolate Cookies', 'Sour Cream & Onion Crisps',
                        'Dark Chocolate Nuts & Sea Salt Bar', 'Peanut Butter Granola Bar'
                    ],
                    'desc' => 'High quality snack made with natural ingredients. Great for sharing.',
                    'source_key' => 'open-food-facts',
                    'source_label' => 'Open Food Facts'
                ],
                'Beverages' => [
                    'brands' => ['Califia Farms', 'Coca-Cola', 'Pepsi', 'LaCroix', 'Gatorade', 'Tropicana', 'Starbucks'],
                    'items' => [
                        'Organic Almond Milk', 'Original Cola Soda Can', 'Lemon Sparkling Water', 
                        'Blue Bolt Energy Drink', '100% Pure Orange Juice', 'Cold Brew Coffee Concentrate'
                    ],
                    'desc' => 'Refreshing beverage, serve chilled. Keep refrigerated after opening.',
                    'source_key' => 'open-food-facts',
                    'source_label' => 'Open Food Facts'
                ],
                'Electronics' => [
                    'brands' => ['Samsung', 'Sony', 'Anker', 'Logitech', 'JBL', 'Belkin', 'SanDisk'],
                    'items' => [
                        'Wireless Charging Pad', 'Bluetooth Noise-Cancelling Headphones', 'Ergonomic Wireless Mouse', 
                        'Portable Bluetooth Speaker', 'High-Speed USB-C Cable', '128GB MicroSD Card'
                    ],
                    'desc' => 'Reliable electronic accessory designed for everyday convenience. Manufacturer warranty included.',
                    'source_key' => 'upcitemdb',
                    'source_label' => 'UPCitemdb'
                ],
                'Cleaning Supplies' => [
                    'brands' => ['Dawn', 'Clorox', 'Lysol', 'Method', 'Mrs. Meyer\'s', 'Windex'],
                    'items' => [
                        'Dawn Ultra Dishwashing Liquid Soap', 'Disinfecting Wipes Citrus', 'Multi-Surface Cleaner Spray', 
                        'Glass & Window Cleaner', 'Liquid Laundry Detergent Lavender'
                    ],
                    'desc' => 'Effective cleaning agent. Tough on grease, stains, and dirt while leaving a fresh fragrance.',
                    'source_key' => 'open-products-facts',
                    'source_label' => 'Open Products Facts'
                ],
                'Pet Food' => [
                    'brands' => ['Blue Buffalo', 'Purina One', 'Royal Canin', 'Hill\'s Science Diet', 'Iams'],
                    'items' => [
                        'Salmon & Sweet Potato Dry Dog Food', 'Tuna & Chicken Pate Wet Cat Food', 
                        'Grain-Free Puppy Kibble', 'Active Health Adult Dog Formula'
                    ],
                    'desc' => 'Nutritious formula packed with essential vitamins and proteins for pet health.',
                    'source_key' => 'open-pet-food-facts',
                    'source_label' => 'Open Pet Food Facts'
                ]
            ];

            $categoryKeys = array_keys($categories);
            $totalCount = 50;

            for ($i = 1; $i <= $totalCount; $i++) {
                // Determine status distribution:
                // - 35 published
                // - 5 draft
                // - 5 pending
                // - 5 rejected
                if ($i <= 35) {
                    $status = InventoryListing::STATUS_PUBLISHED;
                } elseif ($i <= 40) {
                    $status = InventoryListing::STATUS_DRAFT;
                } elseif ($i <= 45) {
                    $status = InventoryListing::STATUS_PENDING;
                } else {
                    $status = InventoryListing::STATUS_REJECTED;
                }

                // Random timestamp spanning the last 3 years
                $ageInSeconds = rand(0, 3 * $oneYear);
                $createdTime = $now - $ageInSeconds;
                
                $publishedTime = null;
                if ($status === InventoryListing::STATUS_PUBLISHED) {
                    $publishedTime = $createdTime + rand(3600, 86400); // published shortly after
                }

                // Choose category and extract details
                $catName = $categoryKeys[$i % count($categoryKeys)];
                $catData = $categories[$catName];
                
                $brand = $catData['brands'][rand(0, count($catData['brands']) - 1)];
                $baseItemName = $catData['items'][rand(0, count($catData['items']) - 1)];
                
                // Add minor variation or brand suffix to prevent duplicate names
                $name = $baseItemName;
                if ($i % 2 === 0) {
                    $name .= ' (' . $brand . ')';
                }

                // Barcode/ISBN generator
                if ($catName === 'Books') {
                    $identifier = '978' . str_pad((string) (1000000000 + $i), 10, '0', STR_PAD_LEFT);
                } else {
                    $identifier = '0' . str_pad((string) (50000000000 + $i), 11, '0', STR_PAD_LEFT);
                }

                // 1. Save Catalog Product
                $product = new CatalogProduct();
                $product->source_key = $catData['source_key'];
                $product->source_label = $catData['source_label'];
                $product->identifier = $identifier;
                $product->name = $name;
                $product->brand = $brand;
                $product->category = $catName;
                $product->description = $catData['desc'] . ' Choice product selected for quality and consumer satisfaction.';
                $product->image_url = $catName === 'Books' ? 'https://covers.openlibrary.org/b/isbn/' . $identifier . '-L.jpg' : null;
                $product->setDecodedAttributes(['seeded_index' => $i]);
                $product->confidence = (string) (0.75 + (rand(0, 20) / 100));
                $product->created_at = $createdTime;
                $product->updated_at = $createdTime + rand(60, 3600);

                $product->detachBehavior('timestamp');
                if (!$product->save()) {
                    throw new \RuntimeException("Could not save product index $i: " . json_encode($product->getErrors()));
                }

                // 2. Save Inventory Listing
                $listing = new InventoryListing();
                $listing->catalog_product_id = $product->id;

                // SKU Generation
                $prefix = strtoupper(substr(preg_replace('/[^a-z0-9]/i', '', $product->source_key), 0, 4));
                $lastDigits = strtoupper(substr(preg_replace('/[^a-z0-9]/i', '', $product->identifier), -8));
                $listing->sku = $prefix . '-' . $lastDigits . '-' . str_pad((string) $i, 3, '0', STR_PAD_LEFT);

                $listing->local_title = $product->name;
                $listing->local_description = $product->description;
                $listing->currency = 'USD';
                
                // Random price: $1.99 to $99.99
                $priceDollars = number_format(1.99 + (rand(0, 9800) / 100), 2, '.', '');
                $listing->setPriceDollars($priceDollars);
                
                // Random stock quantity: 0 for rejected, 1-100 for others
                $listing->stock_quantity = $status === InventoryListing::STATUS_REJECTED ? 0 : rand(2, 85);
                $listing->pickup_available = (rand(0, 10) > 2); // 80% pickup available
                $listing->delivery_radius_km = rand(5, 30);

                // SEO Slug & SEO metadata
                $slugBase = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $product->name));
                $listing->seo_slug = $slugBase . '-' . $i; // unique suffix
                $listing->seo_title = $listing->local_title . ' | Buy Local';
                $listing->seo_description = mb_substr($product->description, 0, 240);

                $listing->status = $status;
                $listing->created_at = $createdTime;
                $listing->updated_at = $createdTime + rand(3600, 86400);
                $listing->published_at = $publishedTime;

                $listing->detachBehavior('timestamp');
                if (!$listing->save()) {
                    throw new \RuntimeException("Could not save listing index $i: " . json_encode($listing->getErrors()));
                }
            }

            $transaction->commit();
            echo "Successfully seeded database with 50 records spanning 3 years!\n";
            return ExitCode::OK;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            echo "Failed to seed database: " . $e->getMessage() . "\n";
            echo $e->getTraceAsString() . "\n";
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }
}
