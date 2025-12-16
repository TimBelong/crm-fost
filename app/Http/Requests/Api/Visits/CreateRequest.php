<?php

namespace App\Http\Requests\Api\Visits;

use App\Http\Requests\Api\BaseRequest;

class CreateRequest extends BaseRequest
{
    public int $branch_id;
    public ?string $visit_type = null;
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
                $serialized, CreateRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'branch_id' => 'integer|required',
            'visit_type' => 'string|nullable',
            'date' => 'integer|nullable',
        ];
    }

    public function getBranchId(): int
    {
        return $this->branch_id;
    }

    public function getVisitType(): ?string
    {
        return $this->visit_type;
    }

    public function getDate(): ?int
    {
        return $this->date;
    }
}