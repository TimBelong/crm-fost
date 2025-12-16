<?php

namespace App\Http\Requests\Crm;

use App\Http\Requests\Api\BaseRequest;

class CalendarTicketsRequest extends BaseRequest
{
    public ?string $start = null;
    public ?string $company_id = null;
    public ?string $supervisor_id = null;
    public ?string $assignee_id = null;
    public ?string $department_id = null;
    public ?string $creator_id = null;
    public ?string $status = null;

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

        $data = $this->isMethod('get') ? $query : $request;

        if (!empty($data)) {
            $serialized = $this->serializer->serialize($data, 'json');
            $this->serializer->deserialize(
                $serialized, CalendarTicketsRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function getStart(): ?string
    {
        return $this->start;
    }

    public function getCompanyId(): ?string
    {
        return $this->company_id;
    }

    public function getSupervisorId(): ?string
    {
        return $this->supervisor_id;
    }

    public function getAssigneeId(): ?string
    {
        return $this->assignee_id;
    }

    public function getDepartmentId(): ?string
    {
        return $this->department_id;
    }

    public function getCreatorId(): ?string
    {
        return $this->creator_id;
    }

    public function getStatus(): ?string
    {
        return (string)$this->status;
    }
}