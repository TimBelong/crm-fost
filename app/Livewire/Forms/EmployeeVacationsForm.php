<?php

namespace App\Livewire\Forms;


use App\Models\Employees;
use App\Models\EmployeesVacation;
use App\Repositories\EmployeesVacationsRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Form;
use Throwable;

class EmployeeVacationsForm extends Form
{
    public ?EmployeesVacation $vacation = null;
    public ?string $from = null;
    public ?string $to = null;
    public ?int $employee_id = null;

    public function setVacation(EmployeesVacation $vacation): void
    {
        $this->vacation = $vacation;
        $this->setEmployeeId($vacation->getEmployeeId());
        $this->setFrom($vacation->getFrom());
        $this->setTo($vacation->getTo());
    }

    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(?int $employee_id): void
    {
        $this->employee_id = $employee_id;
    }

    public function getFrom(): ?string
    {
        return $this->from;
    }

    public function setFrom(?string $from): void
    {
        $this->from = $from;
    }

    public function getTo(): ?string
    {
        return $this->to;
    }

    public function setTo(?string $to): void
    {
        $this->to = $to;
    }

    public function rules(): array
    {
        return [
            'employee_id' => ['required'],
            'from' => ['required'],
            'to' => ['required', 'after_or_equal:from'],
        ];
    }

    /**
     * @return true
     * @throws ValidationException|Throwable
     */
    public function store(): true
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $vacationParams = [
                'employee_id' => $this->getEmployeeId(),
                'from' => $this->getFrom(),
                'to' => $this->getTo(),
            ];

            /** @var EmployeesVacationsRepository $vacationRepository */
            $vacationRepository = app(EmployeesVacationsRepository::class);
            $vacationRepository->create($vacationParams);
        } catch (Throwable $e) {
            DB::rollBack();
            $this->reset();
            throw $e;
        }

        DB::commit();
        $this->reset();

        return true;
    }

    /**
     * @throws ValidationException|Throwable
     */
    public function update(): void
    {
        $this->validate();

        DB::beginTransaction();

        try {
            $employeeParams = [
                'from' => $this->getFrom(),
                'to' => $this->getTo(),
            ];
            /** @var EmployeesVacationsRepository $vacationRepository */
            $vacationRepository = app(EmployeesVacationsRepository::class);
            $vacationRepository->update($this->vacation->getId(), $employeeParams);
        } catch (Throwable $e) {
            DB::rollBack();
            $this->reset();
            throw $e;
        }

        DB::commit();
        $this->reset();
    }
}
