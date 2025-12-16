<?php

declare(strict_types=1);

namespace App\Traits;

use App\Enums\AuditLogEvents;
use App\Models\AuditLogs;
use DateTime;
use Sentry;
use Throwable;

trait Auditable
{
    protected array $originalRelations = [];

    public static function bootAuditable()
    {
        static::retrieved(function ($model) {
            $model->initializeOriginalRelations();
        });

        static::created(function ($model) {
            $model->logAttributeChanges(AuditLogEvents::ADDED);
            $model->logRelationshipChanges();
        });

        static::updated(function ($model) {
            $model->logAttributeChanges(AuditLogEvents::UPDATED);
        });

        static::saved(function ($model) {
            $model->logRelationshipChanges();
        });
    }

    protected function initializeOriginalRelations(): void
    {
        $this->originalRelations = $this->getCurrentRelations();
    }

    protected function logAttributeChanges(?string $action): void
    {
        try {
            $changes = $this->getDirty();

            foreach ($changes as $key => $newValue) {
                // Skip logging for excluded attributes
                if (in_array($key, $this->excludeFromAudit)) {
                    continue;
                }

                $originalValue = $this->getOriginal($key);

                // Skip if the values are semantically the same
                if ($this->areValuesEquivalent($originalValue, $newValue)) {
                    continue;
                }

                AuditLogs::create(
                    [
                        'model_type' => get_class($this),
                        'model_id' => $this->getKey(),
                        'attribute' => $key,
                        'original_value' => $originalValue,
                        'new_value' => $newValue,
                        'action' => $action,
                        'user_id' => auth()->id(),
                        'ip_address' => request()->ip(),
                        'message' => $this->getAttributeAuditLogMessage($key, $originalValue, $newValue),
                    ]
                );
            }
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }
    }

    /**
     * Determine if two values are equivalent (semantically the same).
     */
    protected function areValuesEquivalent($originalValue, $newValue): bool
    {
        // Handle timestamps and dates
        if ($originalValue instanceof DateTime || $newValue instanceof DateTime) {
            return $originalValue == $newValue;
        }

        // Handle strict comparison for other types
        return $originalValue === $newValue;
    }

    protected function logRelationshipChanges(): void
    {
        foreach ($this->originalRelations as $relation => $original) {
            $current = $this->{$relation}()->getQuery()
                ->select(
                    "{$this->{$relation}()->getRelated()->getTable()}.{$this->{$relation}()->getRelated()->getKeyName()}"
                )
                ->pluck($this->{$relation}()->getRelated()->getKeyName())
                ->toArray();

            $added = array_diff($current, $original);
            $removed = array_diff($original, $current);

            foreach ($added as $id) {
                $this->logRelationChange($relation, $id, AuditLogEvents::ADDED);
            }

            foreach ($removed as $id) {
                $this->logRelationChange($relation, $id, AuditLogEvents::REMOVED);
            }
        }
    }

    protected function logRelationChange(string $relation, int $id, string $action): void
    {
        try {
            AuditLogs::create(
                [
                    'model_type' => get_class($this),
                    'model_id' => $this->getKey(),
                    'relation' => $relation,
                    'relation_id' => $id,
                    'action' => $action,
                    'user_id' => auth()->id(),
                    'ip_address' => request()->ip(),
                    'message' => $this->getRelationAuditLogMessage($relation, $id, $action),
                ]
            );
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }
    }

    protected function getCurrentRelations(): array
    {
        $relations = [];

        try {
            if (property_exists($this, 'loggableRelations')) {
                foreach ($this->loggableRelations as $relation) {
                    $relations[$relation] = $this->{$relation}()->getQuery()
                        ->select(
                            "{$this->{$relation}()->getRelated()->getTable()}.{$this->{$relation}()->getRelated()->getKeyName()}"
                        )
                        ->pluck($this->{$relation}()->getRelated()->getKeyName())
                        ->toArray();
                }
            }
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }

        return $relations;
    }
}