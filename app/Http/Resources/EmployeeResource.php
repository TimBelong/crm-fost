<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Employees;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    /**
     * @var Employees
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
            'first_name' => $this->resource->getFirstName(),
            'last_name' => $this->resource->getLastName(),
            'id_document' => $this->resource->getIdDocument(),
            'email' => $this->resource->getEmail(),
            'id_document_valid_date' => $this->resource->getIdDocValidDate()?->format('Y-m-d'),
            'residence_permit' => $this->resource->getResidencePermit(),
            'residence_permit_valid_date' => $this->resource->getRestPermitValidDate()?->format('Y-m-d'),
        ];
    }
}
