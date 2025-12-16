<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Orders;

use App\Http\Requests\Api\BaseRequest;

class WorkTimeRequest extends BaseRequest
{
    public ?int $start_time = null;
    public ?int $end_time = null;
    public ?int $workers_qty = 0;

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
                $serialized, WorkTimeRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'start_time' => 'nullable|integer|min:0',
            'end_time' => 'nullable|integer|min:0|gt:start_time',
            'workers_qty' => 'nullable|integer|min:0',
        ];
    }

    public function getStartTime(): ?int
    {
        return $this->start_time;
    }

    public function getEndTime(): ?int
    {
        return $this->end_time;
    }

    public function getWorkersQty(): ?int
    {
        return $this->workers_qty;
    }
}