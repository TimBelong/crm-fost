<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Visits;

use App\Http\Requests\Api\BaseRequest;

class VisitOrderRequest extends BaseRequest
{
    public ?int $visit_id = null;
    public ?int $order_id = null;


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
                $serialized, VisitOrderRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'visit_id' => 'integer|required',
            'order_id' => 'integer|required',
        ];
    }

    /**
     * @return int|null
     */
    public function getVisitId(): ?int
    {
        return $this->visit_id;
    }

    /**
     * @return int|null
     */
    public function getOrderId(): ?int
    {
        return $this->order_id;
    }
}