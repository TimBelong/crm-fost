<?php

declare(strict_types=1);

namespace App\Livewire\Forms;


use App\Models\Employees;
use App\Services\TicketsService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Validate;
use Livewire\Form;


class MigrateTicketsForm extends Form
{
    #[Validate('required|string')]
    public ?string $due_date = null;
    #[Validate('required|integer')]
    public ?int $from_employee_id = null;
    #[Validate('required|integer')]
    public ?int $to_employee_id = null;
    #[Validate('nullable|array')]
    public ?array $migrate_statuses = [];
    public ?Employees $from_employee = null;
    public ?Employees $to_employee = null;
    public ?Collection $filtered_tickets = null;

    /**
     * @return string|null
     */
    public function getDueDate(): ?string
    {
        return $this->due_date;
    }

    /**
     * @param string|null $due_date
     *
     * @return MigrateTicketsForm
     */
    public function setDueDate(?string $due_date): MigrateTicketsForm
    {
        $this->due_date = $due_date;

        return $this;
    }

    public function setFromEmployee(?Employees $fromEmployee): MigrateTicketsForm
    {
        $this->from_employee = $fromEmployee;

        return $this;
    }

    public function getFromEmployee(): ?Employees
    {
        return $this->from_employee;
    }

    public function setToEmployee(?Employees $toEmployee): MigrateTicketsForm
    {
        $this->to_employee = $toEmployee;

        return $this;
    }

    public function getToEmployee(): ?Employees
    {
        return $this->to_employee;
    }

    public function setToEmployeeId(?int $toEmployeeId): MigrateTicketsForm
    {
        $this->to_employee_id = $toEmployeeId;

        return $this;
    }

    public function getToEmployeeId(): ?int
    {
        return $this->to_employee_id;
    }

    public function toEmployeeLabel(): ?string
    {
        return $this->to_employee?->label();
    }

    public function setFromEmployeeId(?int $fromEmployeeId): MigrateTicketsForm
    {
        $this->from_employee_id = $fromEmployeeId;

        return $this;
    }

    public function getFromEmployeeId(): ?int
    {
        return $this->from_employee_id;
    }

    public function getDueDateTz(): string
    {
        if (empty($this->getDueDate())) {
            return '';
        }

        return Carbon::parse($this->getDueDate())->tz(config('app.timezone_display'))->format('Y-m-d H:i');
    }

    /**
     * @return array|null
     */
    public function getMigrateStatuses(): ?array
    {
        return $this->migrate_statuses;
    }

    /**
     * @param array|null $migrate_statuses
     *
     * @return MigrateTicketsForm
     */
    public function setMigrateStatuses(?array $migrate_statuses): MigrateTicketsForm
    {
        $this->migrate_statuses = $migrate_statuses;

        return $this;
    }

    public function getFilteredTikets(): ?Collection
    {
        return $this->filtered_tickets;
    }

    public function setFilteredTikets(?Collection $filtered_tickets): MigrateTicketsForm
    {
        $this->filtered_tickets = $filtered_tickets;

        return $this;
    }


    public function migrateTickets(): void
    {
        $rules = [
            'from_employee_id' => 'required|integer',
            'to_employee_id' => 'required|integer',
        ];

        $this->validate($rules);

        /** @var TicketsService $ticketsService */
        $ticketsService = app(TicketsService::class);

        $ticketsService->migrate(
            $this->getFromEmployee(),
            $this->getToEmployee(),
            $this->getFilteredTikets()
        );
    }
}
