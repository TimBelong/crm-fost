<?php

namespace App\Http\Requests\Api\PlanningSystem;

use App\Http\Requests\Api\BaseRequest;

class CreateShiftRouteRequest extends BaseRequest
{
    public ?string $hour_start = null;
    public ?string $hour_end = null;
    public ?string $type = null;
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
                $serialized,
                CreateShiftRouteRequest::class,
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
            'hour_start' => 'required|string',
            'hour_end' => 'required|string',
            'type' => 'required|string',
            'note' => 'nullable|string',
        ];
    }

    public function getStart(): string
    {
        return $this->hour_start;
    }

    public function getEnd(): string
    {
        return $this->hour_end;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }
}
