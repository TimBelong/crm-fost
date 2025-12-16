<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Enums\FileTypes;
use App\Enums\PhotoStatuses;
use App\Http\Resources\Cars\ControlsResource;
use App\Models\ClientBranches;
use App\Models\Files;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Sentry;

class CarResource extends JsonResource
{
    public $resource;
    protected ?ClientBranches $branch = null;
    protected ?VisitsSchedule $visit = null;
    protected Collection|array|null $orders = null;

    public function toArray(Request $request): array
    {
        $result = [
            'id' => $this->resource->getId(),
            'lat' => $this->resource->getLatitude(),
            'lng' => $this->resource->getLongitude(),
            'number' => $this->resource->getNumber(),
            'branch_id' => null,
            'branch_name' => null,
            'start_datetime' => null,
            'end_datetime' => null,
            'orders' => null,
            'controls' => new ControlsResource($this->resource->controls),
        ];

        if ($this->branch instanceof ClientBranches) {
            $result['branch_id'] = $this->branch->getId();
            $result['branch_name'] = $this->branch->getLabel();
        }

        if (!empty($this->orders)) {
            $orderIds = collect($this->orders)->pluck('id')->all();

            // Загружаем все файлы одним запросом
            $filesGrouped = Files::whereIn('relation_id', $orderIds)
                ->where('relation_type', Orders::class)
                ->get()
                ->groupBy('relation_id');

            $mainFiles = Files::whereIn('relation_id', $orderIds)
                ->where('relation_type', Orders::class)
                ->where('type', FileTypes::ORDER)
                ->whereNull('deleted_at')
                ->orderByDesc('created_at')
                ->get()
                ->groupBy('relation_id')
                ->map(fn($group) => $group->first());

            $result['orders'] = collect($this->orders)->map(function (Orders $order) use ($filesGrouped, $mainFiles) {
                $orderFiles = $filesGrouped->get($order->id, collect());

                return [
                    'id' => $order->getId(),
                    'number' => $order->getOrderNumber(),
                    'type' => $order->getType(),
                    'work_status' => $order->getWorkStatus(),
                    'status' => $order->getStatus(),
                    'photos' => [
                        'before' => $orderFiles->where('order_status', PhotoStatuses::BEFORE)->pluck('full_url'),
                        'after' => $orderFiles->where('order_status', PhotoStatuses::AFTER)->pluck('full_url'),
                    ],
                    'photo_files' => [
                        'before' => $orderFiles->where('order_status', PhotoStatuses::BEFORE)
                            ->values()
                            ->map(fn(Files $file) => new FileResource($file)),
                        'after' => $orderFiles->where('order_status', PhotoStatuses::AFTER)
                            ->values()
                            ->map(fn(Files $file) => new FileResource($file)),
                    ],
                    'file' => $mainFiles->get($order->id) ? new FileResource($mainFiles->get($order->id)) : null,
                    'reports' => $orderFiles->where('type', PhotoStatuses::ORDER_REPORT)
                        ->values()
                        ->map(fn(Files $file) => new FileResource($file)),
                ];
            })->values();
        }

        if ($this->visit instanceof VisitsSchedule) {

            $result['visit_id'] = $this->visit->getId();
            $result['start_datetime'] = $this->visit->getWorkStartDatetime()?->getTimestamp();
            $result['end_datetime'] = $this->visit->getWorkEndDatetime()?->getTimestamp();

            // Используем уже загруженные связи
            $result['photo_files'] = optional(
                $this->visit->relationLoaded('visitFiles')
                    ? $this->visit->visitFiles
                    : collect()
            )->map(fn(Files $file) => new FileResource($file));

            $result['out_of_order_files'] = optional(
                $this->visit->relationLoaded('outOfOrderFiles')
                    ? $this->visit->outOfOrderFiles
                    : collect()
            )->map(fn(Files $file) => new FileResource($file));
        }

        return $result;
    }

    public function withBranch(ClientBranches $branch): CarResource
    {
        $this->branch = $branch;

        return $this;
    }

    public function withOrders(Collection|array $orders): CarResource
    {
        $this->orders = $orders;

        return $this;
    }

    public function withVisit(VisitsSchedule $visit): CarResource
    {
        $this->visit = $visit;

        return $this;
    }
}