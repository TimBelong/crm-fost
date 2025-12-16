<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\Visits;

use App\Http\Requests\Api\BaseRequest;

class CreateVisitOrderRequest extends BaseRequest
{
    public ?int $visit_id = null;
    public ?string $type = null;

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
                $serialized, CreateVisitOrderRequest::class, 'json',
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
            'type' => 'string|required',
        ];
    }

    /**
     * @return int|null
     */
    public function getVisitId(): ?int
    {
        return $this->visit_id;
    }

    public function getType(): ?string
    {
        return $this->type;
    }
}