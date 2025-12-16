<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\VisitsSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitResource extends JsonResource
{
    /**
     * @var VisitsSchedule
     */
    public $resource;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId(),
            'date' => $this->resource->getDate(),
            'type' => $this->resource->getType(),
            'group_id' => $this->resource->visitGroup?->getId(),
            'branch' => new BranchResource($this->resource->clientBranch),
            'orders' => OrderResource::collection($this->resource->activeOrdersWithParent()),
            'work_start_datetime' => $this->resource->getWorkStartDatetime()?->format('Y-m-d H:i:s'),
            'work_end_datetime' => $this->resource->getWorkEndDatetime()?->format('Y-m-d H:i:s'),
        ];
    }
}
