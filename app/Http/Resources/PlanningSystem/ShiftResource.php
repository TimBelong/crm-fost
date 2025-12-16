<?php

declare(strict_types=1);

namespace App\Http\Resources\PlanningSystem;

use App\Http\Resources\EmployeeResource;
use App\Http\Resources\FileResource;
use App\Models\Shift;
use App\Models\ShiftAttendance;
use App\Models\ShiftRoute;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShiftResource extends JsonResource
{
    /**
     * @var Shift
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
            'id' => $this->resource->getId(),
            'work_start_datetime' => $this->resource->getWorkStartDatetime()?->format('Y-m-d H:i:s'),
            'work_end_datetime' => $this->resource->getWorkEndDatetime()?->format('Y-m-d H:i:s'),
            'supervisor' => new EmployeeResource($this->resource->supervisor),
            'attendance' => $this->resource->shiftAttendance?->map(
                fn(ShiftAttendance $attendance) => new ShiftAttendanceResource($attendance),
            ),
            'routes' => $this->resource->shiftRoutes?->map(
                fn(ShiftRoute $route) => [
                    'id' => $route->getId(),
                    'hour_start' => $route->getHourStart(),
                    'hour_end' => $route->getHourEnd(),
                    'type' => $route->getType(),
                ]
            ) ?: [],
            'attachments' => FileResource::collection($this->resource->attachments),
        ];
    }
}
