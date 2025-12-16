<?php

declare(strict_types=1);

namespace App\Http\Resources\PlanningSystem;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitAttendanceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'visit_group_id' => $this->getVisitGroupId(),
            'employee_id' => $this->getEmployeeId(),
            'start' => $this->getFrom(),
            'end' => $this->getTo(),
            'note' => $this->getNote(),
        ];
    }
}
