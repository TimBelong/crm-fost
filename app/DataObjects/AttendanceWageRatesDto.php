<?php

declare(strict_types=1);

namespace App\DataObjects;

use Illuminate\Contracts\Support\Arrayable;

class AttendanceWageRatesDto implements Arrayable
{
    public function __construct(
        public ?int $employee_id = null,
        public ?int $visit_type_id = null,
        public ?float $amount = null,
    ) {
    }

    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(?int $employee_id): AttendanceWageRatesDto
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    public function getVisitTypeId(): ?int
    {
        return $this->visit_type_id;
    }

    public function setVisitTypeId(?int $visit_type_id): AttendanceWageRatesDto
    {
        $this->visit_type_id = $visit_type_id;

        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): AttendanceWageRatesDto
    {
        $this->amount = $amount;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'employee_id' => $this->employee_id,
            'visit_type_id' => $this->visit_type_id,
            'amount' => $this->amount,
        ];
    }
}

