<?php

declare(strict_types=1);

namespace App\Http\Requests\Crm;

use App\Http\Requests\Api\BaseRequest;

class UploadFilesRequest extends BaseRequest
{
    public ?string $relation_id = null;
    public ?string $relation_type = null;
    public ?string $type = null;
    public ?string $order_status = null;
    public ?string $relation_files = null;
    public ?string $thumbnail_selector = null;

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
                $serialized, UploadFilesRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'relation_id' => 'required|string',
            'relation_type' => 'required|string',
            'type' => 'required|string',
            'order_status' => 'nullable|string',
            'thumbnail_selector' => 'nullable|string',
            'relation_files' => 'nullable|string',
            'file' => 'required|file',
        ];
    }

    /**
     * @return string|null
     */
    public function getRelationId(): ?string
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

    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @return string|null
     */
    public function getOrderStatus(): ?string
    {
        return $this->order_status;
    }

    /**
     * @return string|null
     */
    public function getRelationFiles(): ?string
    {
        return $this->relation_files;
    }

    /**
     * @return string|null
     */
    public function getThumbnailSelector(): ?string
    {
        return $this->thumbnail_selector;
    }
}