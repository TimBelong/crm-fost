<?php

declare(strict_types=1);

namespace App\DataObjects;

use Carbon\Carbon;
use Illuminate\Contracts\Support\Arrayable;

class ShiftAttendanceDto implements Arrayable
{
    public function __construct(
        public ?int $id = null,
        public ?int $shift_id = null,
        public ?int $employee_id = null,
        public ?Carbon $from = null,
        public ?Carbon $to = null,
        public ?int $hours = null,
        public ?float $total = null,
        public ?Carbon $paid = null,
        public ?bool $absence = null,
        public ?string $note = null,
        public ?EmployeesDto $employee = null,
        public bool $manual_time = false,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): ShiftAttendanceDto
    {
        $this->id = $id;

        return $this;
    }

    public function getShiftId(): ?int
    {
        return $this->shift_id;
    }

    public function setShiftId(?int $shift_id): ShiftAttendanceDto
    {
        $this->shift_id = $shift_id;

        return $this;
    }

    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(?int $employee_id): ShiftAttendanceDto
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    public function getFrom(): ?Carbon
    {
        return $this->from;
    }

    public function setFrom(Carbon|string|null $from): ShiftAttendanceDto
    {
        $this->from = $from instanceof Carbon ? $from : ($from ? Carbon::parse($from) : null);

        return $this;
    }

    public function getTo(): ?Carbon
    {
        return $this->to;
    }

    public function setTo(Carbon|string|null $to): ShiftAttendanceDto
    {
        $this->to = $to instanceof Carbon ? $to : ($to ? Carbon::parse($to) : null);

        return $this;
    }

    public function getHours(): ?int
    {
        return $this->hours;
    }

    public function setHours(?int $hours): ShiftAttendanceDto
    {
        $this->hours = $hours;

        return $this;
    }

    public function getTotal(): ?float
    {
        return $this->total;
    }

    public function setTotal(?float $total): ShiftAttendanceDto
    {
        $this->total = $total;

        return $this;
    }

    public function getPaid(): ?Carbon
    {
        return $this->paid;
    }

    public function setPaid(?Carbon $paid): ShiftAttendanceDto
    {
        $this->paid = $paid;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): ShiftAttendanceDto
    {
        $this->note = $note;

        return $this;
    }

    public function getEmployee(): ?EmployeesDto
    {
        return $this->employee;
    }

    public function setEmployee(?EmployeesDto $employee): ShiftAttendanceDto
    {
        $this->employee = $employee;

        return $this;
    }

    public function getAbsence(): ?bool
    {
        return $this->absence;
    }

    public function setAbsence(?bool $absence): ShiftAttendanceDto
    {
        $this->absence = $absence;

        return $this;
    }

    public function getManualTime(): bool
    {
        return $this->manual_time;
    }

    public function setManualTime(bool $manual): ShiftAttendanceDto
    {
        $this->manual_time = $manual;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'shift_id' => $this->shift_id,
            'employee_id' => $this->employee_id,
            'from' => $this->from?->toISOString(),
            'to' => $this->to?->toISOString(),
            'hours' => $this->hours,
            'total' => $this->total,
            'paid' => $this->paid?->toDateString(),
            'absence' => $this->absence,
            'note' => $this->note,
            'employee' => $this->employee?->toArray(),
            'manual_time' => $this->manual_time,
        ];
    }
}
