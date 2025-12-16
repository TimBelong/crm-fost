<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Files;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FileResource extends JsonResource
{
    /**
     * @var Files
     */
    public $resource;

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->getId(),
            'url' => $this->resource->getFullUrl(),
            'thumbnail_url' => $this->resource->getFullThumbnailUrl(),
            'thumgnail_url' => $this->resource->getFullThumbnailUrl(),
            'relation_type' => $this->resource->getRelationType(),
            'relation_id' => $this->resource->getRelationId(),
            'comments' => CommentResource::collection($this->resource->comments()->get()),
        ];
    }
}
