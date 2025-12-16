<?php

declare(strict_types=1);

namespace App\Http\Resources\Cars;

use App\Http\Resources\FileResource;
use App\Models\CarControls;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ControlResource extends JsonResource
{
    /**
     * @var CarControls|null
     */
    public $resource;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        parent::toArray($request);

        return [
            'id' => $this->resource->getId(),
            'date' => $this->resource->getDate(),
            'photo_files' => $this->resource->controlFiles()->get()->map(
                function ($file) {
                    return new FileResource($file);
                }
            ),
        ];
    }
}
