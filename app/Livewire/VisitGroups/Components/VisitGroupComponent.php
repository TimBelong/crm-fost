<?php

declare(strict_types=1);

namespace App\Livewire\VisitGroups\Components;

use App\Livewire\Forms\VisitGroupsForm;
use App\Models\Companies;
use App\Models\Employees;
use App\Models\ShiftVisit;
use App\Models\VisitsSchedule;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\ClientsRepository;
use App\Repositories\EmployeesRepository;
use App\Repositories\ShiftVisitRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Services\ShiftAttendanceService;
use App\Services\ShiftVisitService;
use Livewire\Attributes\On;
use Livewire\Component;

class VisitGroupComponent extends Component
{
    public VisitGroupsForm $form;
    public ?ShiftVisit $shift_visit = null;
    public ?Employees $employee = null;
    public ?VisitsSchedule $visit = null;
    public ?Companies $company = null;
    public ?int $employee_id = null;
    public ?bool $newEmployeeArea = false;
    public ?string $employee_first_name = null;
    public ?string $employee_last_name = null;
    public ?string $employee_document_id = null;
    protected ?ShiftVisitRepository $shiftVisitRepository = null;
    protected ?EmployeesRepository $employeesRepository = null;
    protected ?VisitsScheduleRepository $visitsScheduleRepository = null;
    protected ?ClientsRepository $clientsRepository = null;
    protected ?ClientBranchesRepository $clientBranchesRepository = null;
    protected ?ShiftVisitService $shiftVisitService = null;
    protected ?ShiftAttendanceService $shiftAttendanceService = null;

    public function __construct()
    {
        $this->shiftVisitRepository = app(ShiftVisitRepository::class);
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
        $this->clientsRepository = app(ClientsRepository::class);
        $this->clientBranchesRepository = app(ClientBranchesRepository::class);
        $this->shiftVisitService = app(ShiftVisitService::class);
        $this->shiftAttendanceService = app(ShiftAttendanceService::class);
    }

    public function mount(): void
    {
        $this->form->visit_attendance = collect();
    }

    #[On('visit-group.change.visit')]
    public function changeVisitGroupVisit(?int $visitId = null)
    {
        $this->form->setVisitId($visitId);
        $this->form->setVisit($this->visitsScheduleRepository->findById($visitId));
        $this->skipRender();
    }

    #[On('visit-group.change.supervisor')]
    public function changeVisitGroupSupervisor(?int $supervisorId = null)
    {
        $this->form->setSupervisorId($supervisorId);
        $this->form->setSupervisor($this->employeesRepository->find($supervisorId));
        $this->skipRender();
    }

    #[On('visit-group.change.employee')]
    public function changeAttendanceEmployee(?int $employeeId = null): void
    {
        $this->setEmployeeId($employeeId);
        $this->employee = $this->employeesRepository->find($employeeId);

        if ($this->employee instanceof Employees) {
            $this->shiftAttendanceService->addEmployeeToAttendance(
                $this->form->visit_attendance,
                $this->employee,
                $this->form->visit_group?->getId()
            );
        }
    }

    public function setEmployeeId($employeeId)
    {
        $this->employee_id = $employeeId;
    }

    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    public function addNewEmployee(): void
    {
        $employee = $this->employeesRepository->create([
            'first_name' => $this->employee_first_name,
            'last_name' => $this->employee_last_name,
            'id_document' => $this->employee_document_id,
        ]);

        if ($employee instanceof Employees) {
            $this->shiftVisitService->addEmployeeToAttendance(
                $this->form->visit_attendance,
                $employee,
                $this->form->visit_group?->getId()
            );
        }

        $this->employee_first_name = null;
        $this->employee_last_name = null;
        $this->employee_document_id = null;
        $this->newEmployeeArea = false;
    }

    public function showEmployeeArea(): void
    {
        $this->newEmployeeArea = true;
    }

    public function deleteEmployee(int $index): void
    {
        $this->form->visit_attendance->forget($index);
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}