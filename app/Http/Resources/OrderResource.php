<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Orders;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * @var Orders
     */
    public $resource;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId(),
            'number' => $this->resource->getOrderNumber(),
            'type' => $this->resource->getType(),
            'client_branch_id' => $this->resource->getClientBranchId(),
            'company_id' => $this->resource->getCompanyId(),
            'until_date' => $this->resource->getUntilDate(),
            'note' => $this->resource->getNote(),
            'hmg' => $this->resource->getHmg(),
            'run' => $this->resource->getRun(),
            'status' => $this->resource->getStatus(),
            'work_status' => $this->resource->getWorkStatus(),
            'work_start_time' => $this->resource->getWorkStartTime()?->format('Y-m-d H:i:s'),
            'work_end_time' => $this->resource->getWorkEndTime()?->format('Y-m-d H:i:s'),
            'workers_qty' => $this->resource->getWorkersQuantity(),
            'main_file' => new FileResource($this->resource->file),
            'photo_files' => [
                'before' => FileResource::collection($this->resource->visitFilesBefore()->get()),
                'after' => FileResource::collection($this->resource->visitFilesAfter()->get()),
            ],
            'materials' => OrderMaterialResource::collection($this->resource->materials),
            'reports' => FileResource::collection($this->resource->reports),
        ];
    }
}