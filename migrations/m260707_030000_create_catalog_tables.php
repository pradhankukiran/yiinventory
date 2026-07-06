<?php

declare(strict_types=1);

use yii\db\Migration;

final class m260707_030000_create_catalog_tables extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%catalog_product}}', [
            'id' => $this->primaryKey(),
            'source_key' => $this->string(64)->notNull(),
            'source_label' => $this->string(120)->notNull(),
            'identifier' => $this->string(32)->notNull(),
            'name' => $this->string(255),
            'brand' => $this->string(255),
            'category' => $this->string(255),
            'description' => $this->text(),
            'image_url' => $this->text(),
            'attributes_json' => $this->text(),
            'confidence' => $this->decimal(5, 4)->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-catalog_product-source-identifier',
            '{{%catalog_product}}',
            ['source_key', 'identifier'],
            true
        );
        $this->createIndex('idx-catalog_product-name', '{{%catalog_product}}', 'name');

        $this->createTable('{{%inventory_listing}}', [
            'id' => $this->primaryKey(),
            'catalog_product_id' => $this->integer()->notNull(),
            'sku' => $this->string(80)->notNull(),
            'local_title' => $this->string(255)->notNull(),
            'local_description' => $this->text(),
            'price_cents' => $this->integer()->notNull()->defaultValue(0),
            'currency' => $this->string(3)->notNull()->defaultValue('USD'),
            'stock_quantity' => $this->integer()->notNull()->defaultValue(0),
            'pickup_available' => $this->boolean()->notNull()->defaultValue(true),
            'delivery_radius_km' => $this->integer(),
            'seo_slug' => $this->string(180)->notNull(),
            'seo_title' => $this->string(255),
            'seo_description' => $this->string(500),
            'status' => $this->string(24)->notNull()->defaultValue('draft'),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
            'published_at' => $this->integer(),
        ]);

        $this->createIndex('idx-inventory_listing-product', '{{%inventory_listing}}', 'catalog_product_id');
        $this->createIndex('idx-inventory_listing-sku', '{{%inventory_listing}}', 'sku', true);
        $this->createIndex('idx-inventory_listing-slug', '{{%inventory_listing}}', 'seo_slug', true);
        $this->createIndex('idx-inventory_listing-status', '{{%inventory_listing}}', 'status');
        if ($this->db->driverName !== 'sqlite') {
            $this->addForeignKey(
                'fk-inventory_listing-product',
                '{{%inventory_listing}}',
                'catalog_product_id',
                '{{%catalog_product}}',
                'id',
                'CASCADE',
                'CASCADE'
            );
        }

        $this->createTable('{{%catalog_import_event}}', [
            'id' => $this->primaryKey(),
            'identifier' => $this->string(32)->notNull(),
            'source_key' => $this->string(64)->notNull(),
            'status' => $this->string(24)->notNull(),
            'message' => $this->string(500),
            'results_count' => $this->integer()->notNull()->defaultValue(0),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-catalog_import_event-identifier', '{{%catalog_import_event}}', 'identifier');
        $this->createIndex('idx-catalog_import_event-created', '{{%catalog_import_event}}', 'created_at');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%catalog_import_event}}');
        if ($this->db->driverName !== 'sqlite') {
            $this->dropForeignKey('fk-inventory_listing-product', '{{%inventory_listing}}');
        }
        $this->dropTable('{{%inventory_listing}}');
        $this->dropTable('{{%catalog_product}}');
    }
}
