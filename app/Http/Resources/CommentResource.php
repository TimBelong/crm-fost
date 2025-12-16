<?php

namespace App\Http\Resources;

use App\Models\Comments;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    public ?Comments $comment = null;

    public function __construct($resource)
    {
        $this->comment = $resource;
        parent::__construct($resource);
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $commentRes = [
            'id' => $this->comment->getId(),
            'text' => $this->comment->getContent(),
            'created_at' => $this->comment->created_at,
        ];

        if ($this->comment->user instanceof User) {
            $commentRes['user'] = new UserResource($this->comment->user);
        }

        return $commentRes;
    }
}
