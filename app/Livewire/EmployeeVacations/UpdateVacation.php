<?php

namespace App\Livewire\EmployeeVacations;

use App\Livewire\Forms\EmployeeVacationsForm;
use App\Models\Employees;
use App\Models\Materials;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\EmployeesRepository;
use App\Repositories\EmployeesVacationsRepository;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateVacation extends Component
{
    public Employees $employee;
    public ?int $employeeId = null;
    public EmployeeVacationsForm $form;
    protected ?EmployeesVacationsRepository $employeesVacationsRepository = null;

    public function __construct()
    {
        $this->employeesVacationsRepository = app(EmployeesVacationsRepository::class);
    }

    public function render()
    {
        return view('pages/employees/livewire/update-vacation', [
            'update' => 'update',
        ]);
    }

    #[On('modal.update.vacation')]
    public function mountVacation(int $vacationId)
    {
        $this->form->setVacation($this->employeesVacationsRepository->find($vacationId));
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

    public function save(): void
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Vacation updated'));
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