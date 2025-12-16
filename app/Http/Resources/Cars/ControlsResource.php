<?php

declare(strict_types=1);

namespace App\Http\Resources\Cars;

use App\Models\CarControls;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ControlsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        parent::toArray($request);

        $result = collect();

        if ($this->resource->count() > 0) {
            $result = $this->resource->map(
                function (CarControls $control) {
                    return new ControlResource($control);
                }
            );
        }

        return $result->toArray();
    }
}
