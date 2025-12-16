<?php

namespace App\Http\Requests\Api\Work;

use App\Http\Requests\Api\BaseRequest;

class StartRequest extends BaseRequest
{
    public ?int $visit_id = null;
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
                $serialized, StartRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'visit_id' => 'integer|nullable',
            'date' => 'integer|nullable',
        ];
    }

    public function getVisitId(): ?int
    {
        return $this->visit_id;
    }

    public function getDate(): ?int
    {
        return $this->date;
    }
}