<?php

declare(strict_types=1);

namespace App\DataObjects;

use Illuminate\Contracts\Support\Arrayable;

class WageRateDto implements Arrayable
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?float $amount = null,
        public ?float $hours = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): WageRateDto
    {
        $this->id = $id;

        return $this;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): WageRateDto
    {
        $this->name = $name;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): WageRateDto
    {
        $this->amount = $amount;

        return $this;
    }

    public function getHours(): ?float
    {
        return $this->hours;
    }

    public function setHours(?float $hours): WageRateDto
    {
        $this->hours = $hours;

        return $this;
    }

    public function toArray(): mixed
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'amount' => $this->amount,
            'hours' => $this->hours,
        ];
    }
}