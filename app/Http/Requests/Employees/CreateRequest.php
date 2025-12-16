<?php

namespace App\Http\Requests\Employees;

use App\Http\Requests\Api\BaseRequest;

class CreateRequest extends BaseRequest
{
    public ?string $first_name = null;
    public ?string $last_name = null;
    public ?string $id_document = null;
    public ?string $id_document_valid_date = null;
    public ?bool $residence_permit = null;
    public ?string $residence_permit_valid_date = null;
    public ?string $email = null;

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
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'id_document' => 'nullable|string',
            'id_document_valid_date' => 'nullable|date',
            'residence_permit' => 'nullable|boolean',
            'residence_permit_valid_date' => 'nullable|date',
        ];
    }

    public function getFirstName(): string
    {
        return $this->first_name;
    }

    public function getLastName(): string
    {
        return $this->last_name;
    }

    public function getIdDocument(): ?string
    {
        return $this->id_document;
    }

    public function getIdDocumentValidDate(): ?string
    {
        return $this->id_document_valid_date;
    }

    public function getResidencePermit(): ?int
    {
        return $this->residence_permit;
    }

    public function getResidencePermitValidDate(): ?string
    {
        return $this->residence_permit_valid_date;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
}
