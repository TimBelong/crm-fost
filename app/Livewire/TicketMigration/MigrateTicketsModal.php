<?php

declare(strict_types=1);

namespace App\Livewire\TicketMigration;

use App\Livewire\Forms\MigrateTicketsForm;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class MigrateTicketsModal extends Component
{
    public MigrateTicketsForm $form;
    protected ?EmployeesRepository $employeesRepository = null;
    protected ?TicketsRepository $ticketsRepository = null;

    public function __construct()
    {
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->ticketsRepository = app(TicketsRepository::class);
    }
    public function render()
    {
        return view('pages/employees.livewire.tickets-migrate', [
            'action' => 'update',
        ]);
    }

    #[On('modal.migrate.ticket')]
    public function mountEmployee(int $employeeId)
    {
        $this->form->setFromEmployeeId($employeeId);
        $this->form->setFromEmployee($this->employeesRepository->find($employeeId));

        $this->updateFilteredTickets();
    }

    #[On('tickets.migrate.employee')]
    public function changeEmployeeId(?int $employeeId = null): void
    {
        $this->form->setToEmployeeId($employeeId);
        $this->form->setToEmployee($this->employeesRepository->find($employeeId));
        $this->updateFilteredTickets();
    }

    #[On('tickets.migrate.due_date')]
    public function changeDueDate(?string $dueDate = null): void
    {
        if ($dueDate !== null) {
            $date = Carbon::parse($dueDate, config('app.timezone_display'))->utc()->format('Y-m-d H:i');
            $this->form->setDueDate($date);
        }
        $this->updateFilteredTickets();
    }

    #[On('tickets.migrate.status')]
    public function changeStatus(?string $status = null): void
    {
        $currentStatuses = $this->form->getMigrateStatuses() ?? [];
        if (!in_array($status, $currentStatuses, true)) {
            $currentStatuses[] = $status;
            $this->form->setMigrateStatuses($currentStatuses);
        }

        $this->updateFilteredTickets();
    }

    #[On('tickets.unselect.status')]
    public function unselectStatus(?string $status = null): void
    {
        $currentStatuses = $this->form->getMigrateStatuses() ?? [];
        $updatedStatuses = array_filter($currentStatuses, fn($item) => $item !== $status);
        $this->form->setMigrateStatuses(array_values($updatedStatuses));
        $this->updateFilteredTickets();
    }

    public function updateFilteredTickets(): void
    {
        if (!$this->form->getFromEmployee()) {
            $this->form->filtered_tickets = collect();

            return;
        }

        $this->form->setFilteredTikets($this->ticketsRepository->filterMigratableTickets(
            $this->form->getFromEmployee(),
            $this->form->getDueDate(),
            $this->form->getMigrateStatuses()
        ));
    }

    public function save()
    {
        try {
            $this->form->migrateTickets();
            $this->dispatch('success', __('Tickets migrated'));

            return redirect()->route('employees.index');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }
}
