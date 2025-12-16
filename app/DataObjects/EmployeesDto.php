<?php

declare(strict_types=1);

namespace App\DataObjects;

use Illuminate\Contracts\Support\Arrayable;

class EmployeesDto implements Arrayable
{
    public function __construct(
        public ?int $id = null,
        public ?string $first_name = null,
        public ?string $last_name = null,
        public ?string $id_document = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): EmployeesDto
    {
        $this->id = $id;

        return $this;
    }

    public function getFirstName(): ?string
    {
        return $this->first_name;
    }

    public function setFirstName(?string $first_name): EmployeesDto
    {
        $this->first_name = $first_name;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->last_name;
    }

    public function setLastName(?string $last_name): EmployeesDto
    {
        $this->last_name = $last_name;

        return $this;
    }

    public function getIdDocument(): ?string
    {
        return $this->id_document;
    }

    public function setIdDocument(?string $id_document): EmployeesDto
    {
        $this->id_document = $id_document;

        return $this;
    }

    public function getFullName(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function toArray(): mixed
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'id_document' => $this->id_document,
        ];
    }
}
