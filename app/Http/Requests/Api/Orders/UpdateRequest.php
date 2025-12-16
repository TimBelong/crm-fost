<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Orders;

use App\Http\Requests\Api\BaseRequest;

class UpdateRequest extends BaseRequest
{
    public ?string $status = null;
    public ?string $work_status = null;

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
                $serialized, UpdateRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'status' => 'nullable|string',
            'work_status' => 'nullable|string',
        ];
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function getWorkStatus(): ?string
    {
        return $this->work_status;
    }
}