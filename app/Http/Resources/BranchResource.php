<?php

namespace App\Http\Resources;

use App\Models\ClientBranches;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BranchResource extends JsonResource
{
    public ?ClientBranches $branch = null;
    public function __construct($resource)
    {
        $this->branch = $resource;
        parent::__construct($resource);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->branch->getId(),
            'name' => $this->branch->getLabel(),
            'address' => $this->branch->getAddress(),
            'city' => $this->branch->getCity(),
            'lat' => $this->branch->getLatitude(),
            'lng' => $this->branch->getLongitude(),
        ];
    }
}
