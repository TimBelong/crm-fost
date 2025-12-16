<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Materials;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MaterialResource extends JsonResource
{
    /**
     * @var Materials
     */
    public $resource;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId(),
            'name' => $this->resource->getName(),
            'package_size' => $this->resource->getPackageSize(),
            'package_price' => $this->resource->getPackagePrice(),
            'package_absolute_size' => $this->resource->getPackageAbsolutSize(),
            'package_absolute_price' => $this->resource->getPackageAbsolutPrice(),
        ];
    }
}
