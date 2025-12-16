<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Employees;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeePingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /* @var Employees $this */
        return [
            'last_online_time' => $this->getLastOnlineTime()->format('H:i:s d-m-Y'),
        ];
    }
}
