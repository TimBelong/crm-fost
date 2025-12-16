<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Models\AttendanceWageRates;
use App\Models\VisitTypes;
use App\Services\AttendanceWageRatesService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class AttendanceWageRatesForm extends Form
{
    public ?AttendanceWageRates $attendanceWageRate = null;
    
    public ?int $attendanceWageRateId = null;

    public ?VisitTypes $visitType = null;

    #[Validate('required|int')]
    public ?int $visit_type_id = null;

    #[Validate('required|numeric|min:0')]
    public ?float $amount = null;

    #[Validate('required|string')]
    public ?string $type = null;

    #[Validate('required|boolean')]
    public int $is_active = 1;

    #[Validate('boolean')]
    public bool $update_employee_rates = false;

    public function rules()
    {
        return [
            'visit_type_id' => 'required|int',
            'amount' => 'required|numeric|min:0',
            'type' => 'required|string',
            'is_active' => 'required|boolean',
            'update_employee_rates' => 'boolean',
        ];
    }

    public function getAttendanceWageRateId(): ?int
    {
        return $this->attendanceWageRateId;
    }

    public function setAttendanceWageRateId(?int $attendanceWageRateId): AttendanceWageRatesForm
    {
        $this->attendanceWageRateId = $attendanceWageRateId;
        return $this;
    }

    public function getVisitTypeId(): ?int
    {
        return $this->visit_type_id;
    }

    public function setVisitTypeId(?int $visit_type_id): AttendanceWageRatesForm
    {
        $this->visit_type_id = $visit_type_id;
        return $this;
    }

    public function getVisitType(): ?VisitTypes
    {
        return $this->visitType;
    }

    public function setVisitType(?VisitTypes $visitType): AttendanceWageRatesForm
    {
        $this->visitType = $visitType;
        return $this;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): AttendanceWageRatesForm
    {
        $this->amount = $amount;
        return $this;
    }

    public function getIsActive(): int
    {
        return $this->is_active;
    }

    public function setIsActive(int $is_active): AttendanceWageRatesForm
    {
        $this->is_active = $is_active;
        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(?string $type): AttendanceWageRatesForm
    {
        $this->type = $type;
        return $this;
    }

    public function getUpdateEmployeeRates(): bool
    {
        return $this->update_employee_rates;
    }

    public function setUpdateEmployeeRates(bool $update_employee_rates): AttendanceWageRatesForm
    {
        $this->update_employee_rates = $update_employee_rates;
        return $this;
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate($this->rules());
        /** @var AttendanceWageRatesService $attendanceWageRatesService */
        $attendanceWageRatesService = app(AttendanceWageRatesService::class);
        
        $attendanceWageRatesService->createWageRate(
            $this->getVisitTypeId(),
            $this->getAmount(),
            $this->getType(),
            $this->getIsActive(),
            $this->getUpdateEmployeeRates()
        );

        $this->reset();
        return true;
    }

    /**
     * @throws Throwable
     * @throws ValidationException
     */
    public function update(): void
    {
        $this->validate($this->rules());

        /** @var AttendanceWageRatesService $attendanceWageRatesService */
        $attendanceWageRatesService = app(AttendanceWageRatesService::class);
        
        $attendanceWageRatesService->updateWageRate(
            $this->getAttendanceWageRateId(),
            $this->getVisitTypeId(),
            $this->getAmount(),
            $this->getType(),
            $this->getIsActive(),
            $this->getUpdateEmployeeRates()
        );

        $this->reset();
    }
}

