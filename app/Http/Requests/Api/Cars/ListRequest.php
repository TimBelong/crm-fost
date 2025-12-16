<?php

namespace App\Http\Requests\Api\Cars;

use App\Http\Requests\Api\BaseRequest;

class ListRequest extends BaseRequest
{
    public ?string $spz = null;
    public ?int $control_date_from = null;
    public ?int $control_date_to = null;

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
                $serialized, ListRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'spz' => 'string|nullable',
            'control_date_from' => 'integer|nullable',
            'control_date_to' => 'integer|nullable',
        ];
    }

    /**
     * @return string|null
     */
    public function getSpz(): ?string
    {
        return $this->spz;
    }

    /**
     * @return int|null
     */
    public function getControlDateFrom(): ?int
    {
        return $this->control_date_from;
    }

    /**
     * @return int|null
     */
    public function getControlDateTo(): ?int
    {
        return $this->control_date_to;
    }
}