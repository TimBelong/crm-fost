<?php

namespace App\Http\Resources;

use App\Models\Files;
use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrdersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $result = collect();

        if ($this->resource->count() > 0) {
            $result = $this->resource->map(
                function (Orders $order) {
                    return new OrderResource($order);
                }
            );
        }

        return $result->toArray();
    }
}
