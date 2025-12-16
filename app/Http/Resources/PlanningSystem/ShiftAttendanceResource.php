<?php

namespace App\Http\Resources\PlanningSystem;

use App\Http\Resources\EmployeeResource;
use App\Models\ShiftAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShiftAttendanceResource extends JsonResource
{
    /**
     * @var ShiftAttendance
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
            'employee' => new EmployeeResource($this->resource->employee),
            'absence' => $this->resource->getAbsence(),
            'from' => $this->resource->getFrom() ? Carbon::parse($this->resource->getFrom())?->format('Y-m-d H:i:s')
                : null,
            'to' => $this->resource->getTo() ? Carbon::parse($this->resource->getTo())?->format('Y-m-d H:i:s') : null,
            'total' => $this->resource->getTotal(),
            'note' => $this->resource->getNote(),
        ];
    }
}
