<?php

namespace App\Livewire\EmployeeVacations;

use App\Livewire\Forms\EmployeeVacationsForm;
use App\Models\Employees;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class ControlVacations extends Component
{
    public ?Employees $employee = null;
    public ?int $employeeId = null;
    public EmployeeVacationsForm $form;

    public function render()
    {
        return view('pages/employees/livewire/vacations', [
            'action' => 'add',
        ]);
    }

    public function mount(): void
    {
        $this->form->setEmployeeId($this->employee->getId());
    }

    public function boot(): void
    {
        $this->form->employee_id = $this->employee->getId();
    }


    #[On('employee.change.vacation_from')]
    public function changeVacationsFrom(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setFrom(Carbon::parse($date)->format('Y-m-d'));
            $this->skipRender();
        }
    }

    #[On('employee.change.vacation_to')]
    public function changeVacationsTo(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setTo(Carbon::parse($date)->format('Y-m-d'));
            $this->skipRender();
        }
    }

    #[On('vacation-deleted')]
    public function refreshVacations(): void
    {
        $this->dispatch('$refresh');
    }

    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Vacation created'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}