<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Relations\AuditableBelongsToMany;
use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    protected array $originalRelations = [];

    /**
     * Override belongsToMany with custom logic for auditing.
     */
    public function belongsToMany(
        $related,
        $table = null,
        $foreignPivotKey = null,
        $relatedPivotKey = null,
        $parentKey = null,
        $relatedKey = null,
        $relation = null
    ): AuditableBelongsToMany {
        $instance = $this->newRelatedInstance($related);

        $foreignPivotKey = $foreignPivotKey ?: $this->getForeignKey();
        $relatedPivotKey = $relatedPivotKey ?: $instance->getForeignKey();

        $table = $table ?: $this->joiningTable($related);

        return new AuditableBelongsToMany(
            $instance->newQuery(),
            $this,
            $table,
            $foreignPivotKey,
            $relatedPivotKey,
            $parentKey ?: $this->getKeyName(),
            $relatedKey ?: $instance->getKeyName(),
            $relation ?: $this->guessBelongsToManyRelation()
        );
    }

    public function getAttributeAuditLogMessage(string $key, string $originalValue, string $newValue): array
    {
        return [
            'The :attribute attribute was updated from :original to :new.',
            [
                'attribute' => $key,
                'original' => $originalValue,
                'new' => $newValue,
            ],
        ];
    }

    public function getRelationAuditLogMessage(string $relation, int $id, string $action): array
    {
        $relation = ucfirst($relation);

        return ["The {$relation} with ID {$id} was {$action}.", []];
    }
}