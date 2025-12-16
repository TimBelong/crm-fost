<?php

namespace App\Http\Requests\Api\PlanningSystem;

use App\Http\Requests\Api\BaseRequest;

class EmployeeAbsenceRequest extends BaseRequest
{
    public ?bool $absence = null;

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
                $serialized,
                EmployeeAbsenceRequest::class,
                'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'absence' => 'required|boolean',
        ];
    }

    public function getAbsence(): ?bool
    {
        return $this->absence;
    }
}
