<?php

declare(strict_types=1);

namespace app\modules\catalog\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $identifier
 * @property string $source_key
 * @property string $status
 * @property string|null $message
 * @property int $results_count
 * @property int $created_at
 */
class CatalogImportEvent extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%catalog_import_event}}';
    }

    public function rules(): array
    {
        return [
            [['identifier', 'source_key', 'status', 'created_at'], 'required'],
            [['results_count', 'created_at'], 'integer'],
            [['identifier'], 'string', 'max' => 32],
            [['source_key'], 'string', 'max' => 64],
            [['status'], 'string', 'max' => 24],
            [['message'], 'string', 'max' => 500],
        ];
    }

    public static function record(string $identifier, string $sourceKey, string $status, int $resultsCount, ?string $message = null): self
    {
        $event = new self();
        $event->identifier = $identifier;
        $event->source_key = $sourceKey;
        $event->status = $status;
        $event->results_count = $resultsCount;
        $event->message = $message;
        $event->created_at = time();
        $event->save(false);

        return $event;
    }
}
