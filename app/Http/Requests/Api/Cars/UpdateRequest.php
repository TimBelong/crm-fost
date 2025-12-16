<?php

namespace App\Http\Requests\Api\Cars;

use App\Http\Requests\Api\BaseRequest;

class UpdateRequest extends BaseRequest
{
    public ?string $lat = null;
    public ?string $lng = null;
    public ?string $number = null;
    public ?string $status = null;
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
            'lat' => 'nullable|string',
            'lng' => 'nullable|string',
            'number' => 'nullable|string',
            'status' => 'nullable|string',
            'date' => 'nullable|integer',
        ];
    }

    /**
     * @return string|null
     */
    public function getLat(): ?string
    {
        return $this->lat;
    }

    /**
     * @return string|null
     */
    public function getLng(): ?string
    {
        return $this->lng;
    }

    /**
     * @return string|null
     */
    public function getNumber(): ?string
    {
        return $this->number;
    }

    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @return int|null
     */
    public function getDate(): ?int
    {
        return $this->date;
    }
}