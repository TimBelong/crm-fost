<?php

declare(strict_types=1);

namespace App\Http\Requests\Api\PlanningSystem;

use App\Http\Requests\Api\BaseRequest;

class DeleteVisitAttendanceRequest extends BaseRequest
{
    public ?int $group_id = null;
    public ?int $employee_id = null;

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
                $serialized, DeleteVisitAttendanceRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'group_id' => 'required|integer',
            'employee_id' => 'required|integer',
        ];
    }

    public function getGroupId(): int
    {
        return $this->group_id;
    }

    public function getEmployeeId(): int
    {
        return $this->employee_id;
    }
}
