<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Files;

use App\Http\Requests\Api\BaseRequest;

class SendRequest extends BaseRequest
{
    public ?int $relation_id = null;
    public ?string $relation_type = null;
    public ?string $file_type = null;
    public ?string $status = null;
    /**
     * @var string[]|null
     */
    public ?array $files_list = null;
    public ?int $date = null;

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
                $serialized, SendRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'relation_id' => 'required|integer',
            'relation_type' => 'required|string',
            'status' => 'string|nullable',
            'file_type' => 'string|nullable',
            'files_list' => 'array|nullable',
            'date' => 'integer|nullable',
        ];
    }

    public function getDate(): ?int
    {
        return $this->date;
    }

    public function getRelationId(): int
    {
        return $this->relation_id;
    }

    public function getRelationType(): string
    {
        return $this->relation_type;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getFileType(): ?string
    {
        return $this->file_type;
    }

    public function getFilesList(): ?array
    {
        return $this->files_list;
    }
}