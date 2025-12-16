<?php

namespace App\Http\Requests\Api\PlanningSystem;

use App\Http\Requests\Api\BaseRequest;

class AddEmployeeHoursToShiftRequest extends BaseRequest
{
    public ?int $start = null;
    public ?int $end = null;
    public ?string $note = null;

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
                $serialized, AddEmployeeHoursToShiftRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'start' => 'integer|required',
            'end' => 'integer|required',
            'note' => 'nullable|string',
        ];
    }

    public function getStart(): ?int
    {
        return $this->start;
    }

    public function getEnd(): ?int
    {
        return $this->end;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }
}
