<?php

declare(strict_types=1);

namespace App\DataObjects;

use Illuminate\Contracts\Support\Arrayable;

class ShiftRoutesDto implements Arrayable
{
    public function __construct(
        public ?int $id = null,
        public ?int $shift_id = null,
        public ?string $hour_start = null,
        public ?string $hour_end = null,
        public ?string $type = null,
        public ?string $note = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): ShiftRoutesDto
    {
        $this->id = $id;

        return $this;
    }

    public function getShiftId(): ?int
    {
        return $this->shift_id;
    }

    public function setShiftId(?int $shift_id): ShiftRoutesDto
    {
        $this->shift_id = $shift_id;

        return $this;
    }

    public function getHourStart(): ?string
    {
        return $this->hour_start;
    }

    public function setHourStart(?string $hour_start): ShiftRoutesDto
    {
        $this->hour_start = $hour_start;

        return $this;
    }

    public function getHourEnd(): ?string
    {
        return $this->hour_end;
    }

    public function setHourEnd(?string $hour_end): ShiftRoutesDto
    {
        $this->hour_end = $hour_end;

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): ShiftRoutesDto
    {
        $this->type = $type;

        return $this;
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): ShiftRoutesDto
    {
        $this->note = $note;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'visit_group_id' => $this->shift_id,
            'hour_start' => $this->hour_start,
            'hour_end' => $this->hour_end,
            'type' => $this->type,
            'note' => $this->note,
        ];
    }
}
