<?php

declare(strict_types=1);

namespace App\Http\Resources\PlanningSystem;

use App\Models\ShiftRoute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShiftRouteResource extends JsonResource
{
    /**
     * @var ShiftRoute
     */
    public $resource;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'shift_id' => $this->resource->getShiftId(),
            'hour_start' => $this->getHourStart(),
            'hour_end' => $this->getHourEnd(),
            'type' => $this->getType(),
            'note' => $this->getNote(),
        ];
    }
}
