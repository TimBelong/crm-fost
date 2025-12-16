<?php

declare(strict_types=1);

namespace App\Models\Relations;

use App\Enums\AuditLogEvents;
use App\Models\AuditLogs;
use App\Models\BaseModel;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Sentry;
use Throwable;

class AuditableBelongsToMany extends BelongsToMany
{
    /**
     * @var BaseModel
     */
    protected $parent;

    public function sync($ids, $detaching = true): array
    {
        // Fetch the original state of the relation
        $original = $this->getPivotIds();

        // Perform the sync operation
        $result = parent::sync($ids, $detaching);

        // Fetch the current state
        $current = $this->getPivotIds();

        // Detect changes
        $added = array_diff($current, $original);
        $removed = array_diff($original, $current);

        // Log changes
        foreach ($added as $id) {
            $this->logChange(AuditLogEvents::ADDED, $id);
        }

        foreach ($removed as $id) {
            $this->logChange(AuditLogEvents::REMOVED, $id);
        }

        return $result;
    }

    /**
     * Fetch pivot IDs with explicit qualification to avoid ambiguity.
     */
    protected function getPivotIds(): array
    {
        return $this->newPivotQuery()
            ->select("{$this->table}.{$this->relatedPivotKey}") // Qualify the related key
            ->pluck($this->relatedPivotKey)
            ->toArray();
    }

    /**
     * Log changes for added or removed relations.
     */
    protected function logChange(string $action, int $id): void
    {
        try {
            AuditLogs::create(
                [
                    'model_type' => get_class($this->parent),
                    'model_id' => $this->parent->getKey(),
                    'relation' => $this->relationName,
                    'relation_id' => $id,
                    'action' => $action,
                    'user_id' => auth()->id(),
                    'ip_address' => request()->ip(),
                    'message' => $this->parent->getRelationAuditLogMessage($this->relationName, $id, $action),
                ]
            );
        } catch (Throwable $e) {
            Sentry::captureException($e);
        }
    }
}