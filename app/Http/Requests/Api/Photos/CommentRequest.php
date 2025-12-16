<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Photos;

use App\Http\Requests\Api\BaseRequest;

class CommentRequest extends BaseRequest
{
    public ?int $file_id = null;
    public ?int $relation_id = null;
    public ?string $relation_type = null;
    public ?string $comment = null;

    public function initialize(
        array $query = [],
        array $request = [],
        array $attributes = [],
        array $cookies = [],
        array $files = [],
        array $server = [],
        $content = null
    ): void {
        parent::initialize($query, $request, $attributes, $cookies, $files, $server, $content);

        if (!empty($request)) {
            $serialized = $this->serializer->serialize($request, 'json');
            $this->serializer->deserialize(
                $serialized, CommentRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'file_id' => 'integer|nullable',
            'relation_id' => 'nullable|integer',
            'relation_type' => 'nullable|string',
            'comment' => 'string|nullable',
        ];
    }

    /**
     * @return int|null
     */
    public function getFileId(): ?int
    {
        return $this->file_id;
    }

    /**
     * @return string|null
     */
    public function getComment(): ?string
    {
        return $this->comment;
    }

    /**
     * @return int|null
     */
    public function getRelationId(): ?int
    {
        return $this->relation_id;
    }

    /**
     * @return string|null
     */
    public function getRelationType(): ?string
    {
        return $this->relation_type;
    }
}