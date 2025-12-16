<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VisitGroupsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'employees' => $this->attendances->map(fn($attendance) => [
                'id' => $attendance->employee->getId(),
                'name' => $attendance->employee->getFullName(),
                'email' => $attendance->employee->getEmail(),
            ])
        ];
    }
}
