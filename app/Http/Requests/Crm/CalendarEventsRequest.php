<?php

namespace App\Http\Requests\Crm;

use App\Http\Requests\Api\BaseRequest;

class CalendarEventsRequest extends BaseRequest
{
    public ?string $start = null;
    public ?string $client_branch_id = null;
    public ?string $client_id = null;
    public ?string $visit_type = null;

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
                $serialized, CalendarEventsRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'start' => 'string|nullable',
            'client_branch_id' => 'string|nullable',
            'client_id' => 'string|nullable',
            'visit_type' => 'string|nullable',
        ];
    }

    /**
     * @return string|null
     */
    public function getStart(): ?string
    {
        return $this->start;
    }

    /**
     * @return string|null
     */
    public function getClientBranchId(): ?string
    {
        return $this->client_branch_id;
    }

    /**
     * @return string|null
     */
    public function getClientId(): ?string
    {
        return $this->client_id;
    }

    /**
     * @return string|null
     */
    public function getVisitType(): ?string
    {
        return $this->visit_type;
    }
}