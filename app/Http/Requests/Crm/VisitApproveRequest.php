<?php

namespace App\Http\Requests\Crm;

use App\Http\Requests\Api\BaseRequest;

class VisitApproveRequest extends BaseRequest
{
    public string $visitId;
    public string $approvedBy;
    public string $isApproved;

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
                $serialized, VisitApproveRequest::class, 'json',
                [
                    'object_to_populate' => $this,
                ]
            );
        }
    }

    public function rules(): array
    {
        return [
            'visitId' => 'string|nullable',
            'approvedBy' => 'string|nullable',
            'isApproved' => 'string|required',
        ];
    }

    /**
     * @return string
     */
    public function getVisitId(): string
    {
        return $this->visitId;
    }

    /**
     * @return string
     */
    public function getApprovedBy(): string
    {
        return $this->approvedBy;
    }

    /**
     * @return string
     */
    public function getIsApproved(): string
    {
        return $this->isApproved;
    }

    public function isApproved(): bool
    {
        return $this->isApproved === 'true';
    }
}