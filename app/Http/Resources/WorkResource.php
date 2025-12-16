<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\VisitsSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkResource extends JsonResource
{
    /**
     * @var VisitsSchedule
     */
    public $resource;

    public function toArray(Request $request): array
    {
        parent::toArray($request);

        return [
            'visit_id' => $this->resource->getId(),
            'work_start_datetime' => $this->resource->work_start_datetime?->getTimestamp(),
            'work_end_datetime' => $this->resource->work_end_datetime?->getTimestamp(),
            'status' => $this->resource->getStatus(),
            'staff_qty' => $this->resource->getStaffQty(),
        ];
    }
}
