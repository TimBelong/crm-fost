<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\AuditLogEvents;
use App\Models\AuditLogs;
use App\Models\Cars;
use App\Models\Files;
use App\Models\Orders;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\AbstractObjectNormalizer;
use Symfony\Component\Serializer\Serializer;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Throwable;

class AuditLogsRepository extends AbstractRepository
{
    protected Serializer $serializer;

    public function __construct(Serializer $serializer)
    {
        $this->serializer = $serializer;
    }

    /**
     * @return AuditLogs[]|Collection
     */
    public function all(): Collection|array
    {
        return AuditLogs::all();
    }

    public function find($id): Model|Collection|AuditLogs|array|null
    {
        return AuditLogs::find($id);
    }

    public function create($attributes): Model|AuditLogs
    {
        return AuditLogs::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return AuditLogs::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return AuditLogs::find($id)->delete();
    }

    public function findLogsByModel(?Model $model = null)
    {
        if ($model !== null) {
            return AuditLogs::query()
                ->where('model_type', get_class($model))
                ->where('model_id', $model->getId())
                ->orderBy('id', 'desc')
                ->get()
                ->map(function (AuditLogs $log) {
                    $message = __($log->getMessage()[0], $log->getMessage()[1] ?? []);
                    $log->formattedMessage = $message;

                    return $log;
                });
        }

        return collect();
    }

    public function createFileScanAuditLog(
        ?string $modelType = null,
        ?int $modelId = null,
        ?string $message = null,
        ?array $messageParams = null,
    ): ?AuditLogs {
        try {
            if (is_null($modelType) || is_null($modelId) || is_null($message)) {
                return null;
            }

            return AuditLogs::create(
                [
                    'model_type' => $modelType,
                    'model_id' => $modelId,
                    'action' => AuditLogEvents::EXTRACTED_FROM_PDF,
                    'user_id' => Auth::user()?->getId(),
                    'ip_address' => request()->ip(),
                    'message' => [$message, $messageParams],
                ]
            );
        } catch (Throwable) {
            return null;
        }
    }
}