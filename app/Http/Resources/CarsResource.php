<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Cars;
use App\Models\ClientBranches;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;

class CarsResource extends JsonResource
{
    protected ?ClientBranches $branch = null;
    protected ?VisitsSchedule $visit = null;
    /**
     * @var Collection|Orders[]
     */
    protected Collection|array|null $orders = null;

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
                function (Cars $car) {
                    return new CarResource($car);
                }
            );
        }

        return $result->toArray();
    }
}
