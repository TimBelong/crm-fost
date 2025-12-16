<?php

declare(strict_types=1);

namespace App\Livewire\Tickets;

use App\Models\Companies;
use App\Models\Departments;
use App\Models\Employees;
use App\Repositories\CompaniesRepository;
use App\Repositories\DepartmentsRepository;
use App\Repositories\EmployeesRepository;
use App\Services\TicketsService;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class TicketsStats extends Component
{
    #[Url]
    public ?int $assignee_id = null;
    #[Url]
    public ?int $supervisor_id = null;
    #[Url]
    public ?int $company_id = null;
    #[Url]
    public ?int $department_id = null;
    #[Url]
    public ?int $creator_id = null;
    #[Url]
    public ?string $status = null;
    public ?int $employee_id = null;
    public ?Employees $assignee = null;
    public ?Employees $supervisor = null;
    public ?Companies $company = null;
    public ?Departments $department = null;
    public ?Employees $employee = null;
    /**
     * @var TicketsService|null
     */
    protected ?TicketsService $ticketsService = null;
    protected ?EmployeesRepository $employeesRepository = null;
    protected ?CompaniesRepository $companiesRepository = null;
    protected ?DepartmentsRepository $departmentsRepository = null;
    public ?int $totalTickets = null;
    public ?int $openTickets = null;
    public ?int $inProgressTickets = null;
    public ?int $resolvedTickets = null;
    public ?int $closedTickets = null;
    public ?int $expiredTickets = null;

    public function __construct()
    {
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->ticketsService = app(TicketsService::class);
        $this->companiesRepository = app(CompaniesRepository::class);
        $this->departmentsRepository = app(DepartmentsRepository::class);
    }

    public function mount(): void
    {
        $ticketsStats = $this->ticketsService->ticketsStats();

        $this->totalTickets = $ticketsStats->getTotal();
        $this->openTickets = $ticketsStats->getOpenTickets();
        $this->inProgressTickets = $ticketsStats->getInProgressTickets();
        $this->resolvedTickets = $ticketsStats->getResolvedTickets();
        $this->closedTickets = $ticketsStats->getClosedTickets();
        $this->expiredTickets = $ticketsStats->getExpiredTickets();

        if ($this->getAssigneeId() !== null) {
            $this->setAssignee($this->employeesRepository->find($this->getAssigneeId()));
        }

        if ($this->getSupervisorId() !== null) {
            $this->setSupervisor($this->employeesRepository->find($this->getSupervisorId()));
        }

        if ($this->getEmployeeId() !== null) {
            $this->setEmployee($this->employeesRepository->find($this->getEmployeeId()));
        }

        if ($this->getCompanyId() !== null) {
            $this->setCompany($this->companiesRepository->find($this->getCompanyId()));
        }

        if ($this->getDepartmentId() !== null) {
            $this->setDepartment($this->departmentsRepository->find($this->getDepartmentId()));
        }
    }

    public function render()
    {
        return view('pages/tickets.livewire.tickets-stats', [
            'totalTickets' => $this->totalTickets,
            'openTickets' => $this->openTickets,
            'inProgressTickets' => $this->inProgressTickets,
            'resolvedTickets' => $this->resolvedTickets,
        ]);
    }

    public function search(): void
    {
        $ticketsStats = $this->ticketsService->ticketsStats(
            $this->getSupervisorId(),
            $this->getAssigneeId(),
            $this->getCompanyId(),
            $this->getDepartmentId(),
            $this->getCreatorId(),
            $this->getStatus(),
        );

        $this->totalTickets = $ticketsStats->getTotal();
        $this->openTickets = $ticketsStats->getOpenTickets();
        $this->inProgressTickets = $ticketsStats->getInProgressTickets();
        $this->resolvedTickets = $ticketsStats->getResolvedTickets();
        $this->expiredTickets = $ticketsStats->getExpiredTickets();
        $this->dispatch('tickets.stats.search');
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->dispatch('tickets.stats.reset', $this->all());
    }

    #[On('tickets.stats.change.assignee')]
    public function changeAssigneeStat(?int $assigneeId): void
    {
        $this->setAssigneeId($assigneeId);
        $this->setAssignee($this->employeesRepository->find($assigneeId));
        $this->setSupervisorId(null);
        $this->setSupervisor(null);
        $this->dispatch('tickets.stats.search', $this->all());
    }

    #[On('tickets.stats.change.supervisor')]
    public function changeSupervisorStat(?int $supervisorId): void
    {
        $this->setSupervisorId($supervisorId);
        $this->setSupervisor($this->employeesRepository->find($supervisorId));
        $this->setAssigneeId(null);
        $this->setAssignee(null);
        $this->dispatch('tickets.stats.search', $this->all());
    }

    #[On('tickets.stats.change.company')]
    public function changeCompany(?int $companyId): void
    {
        if ($companyId === 0) {
            $companyId = null;
        }

        if ($companyId !== null) {
            $this->setCompanyId($companyId);
            $this->setCompany($this->companiesRepository->find($companyId));
        } else {
            $this->setCompanyId(null);
            $this->setCompany(null);
        }
        $this->dispatch('tickets.stats.search', $this->all());
    }

    #[On('tickets.stats.change.department')]
    public function changeDepartment(?int $departmentId): void
    {
        $this->setDepartmentId($departmentId);
        $this->setDepartment($this->departmentsRepository->find($departmentId));
        $this->skipRender();
        $this->dispatch('tickets.stats.search', $this->all());
    }

    #[On('tickets.stats.change.creator')]
    public function changeCreator(?int $employeeId): void
    {
        $this->setEmployeeId($employeeId);
        $this->setEmployee($this->employeesRepository->find($employeeId));
        $this->setCreatorId($this->employee->getUserId());
        $this->skipRender();
        $this->dispatch('tickets.stats.search', $this->all());
    }

    #[On('tickets.stats.change.status')]
    public function changeStatus(?string $status): void
    {
        $this->setStatus($status);
        $this->skipRender();
        $this->dispatch('tickets.stats.search', $this->all());
    }

    /**
     * @return Employees|null
     */
    public function getAssignee(): ?Employees
    {
        return $this->assignee;
    }

    /**
     * @param Employees|null $assignee
     *
     * @return TicketsStats
     */
    public function setAssignee(?Employees $assignee): TicketsStats
    {
        $this->assignee = $assignee;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getAssigneeId(): ?int
    {
        return $this->assignee_id;
    }

    /**
     * @param int|null $assignee_id
     *
     * @return TicketsStats
     */
    public function setAssigneeId(?int $assignee_id): TicketsStats
    {
        $this->assignee_id = $assignee_id;

        return $this;
    }

    public function refreshData()
    {
        $this->render();
    }

    /**
     * @return Employees|null
     */
    public function getSupervisor(): ?Employees
    {
        return $this->supervisor;
    }

    /**
     * @param Employees|null $supervisor
     *
     * @return TicketsStats
     */
    public function setSupervisor(?Employees $supervisor): TicketsStats
    {
        $this->supervisor = $supervisor;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getSupervisorId(): ?int
    {
        return $this->supervisor_id;
    }

    /**
     * @param int|null $supervisor_id
     *
     * @return TicketsStats
     */
    public function setSupervisorId(?int $supervisor_id): TicketsStats
    {
        $this->supervisor_id = $supervisor_id;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    /**
     * @param int|null $company_id
     *
     * @return TicketsStats
     */
    public function setCompanyId(?int $company_id): TicketsStats
    {
        $this->company_id = $company_id;

        return $this;
    }

    /**
     * @param Companies|null $company
     *
     * @return TicketsStats
     */
    public function setCompany(?Companies $company): TicketsStats
    {
        $this->company = $company;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getDepartmentId(): ?int
    {
        return $this->department_id;
    }

    /**
     * @param int|null $department_id
     *
     * @return TicketsStats
     */
    public function setDepartmentId(?int $department_id): TicketsStats
    {
        $this->department_id = $department_id;

        return $this;
    }

    /**
     * @param Departments|null $department
     *
     * @return TicketsStats
     */
    public function setDepartment(?Departments $department): TicketsStats
    {
        $this->department = $department;

        return $this;
    }

    public function getDepartmentName(): ?string
    {
        return $this->department?->getName();
    }

    /**
     * @return int|null
     */
    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    /**
     * @param int|null $employee_id
     *
     * @return TicketsStats
     */
    public function setEmployeeId(?int $employee_id): TicketsStats
    {
        $this->employee_id = $employee_id;

        return $this;
    }

    /**
     * @return Employees|null
     */
    public function getEmployee(): ?Employees
    {
        return $this->employee;
    }

    /**
     * @param Employees|null $employee
     *
     * @return TicketsStats
     */
    public function setEmployee(?Employees $employee): TicketsStats
    {
        $this->employee = $employee;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCreatorId(): ?int
    {
        return $this->creator_id;
    }

    /**
     * @param int|null $creator_id
     *
     * @return TicketsStats
     */
    public function setCreatorId(?int $creator_id): TicketsStats
    {
        $this->creator_id = $creator_id;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param string|null $status
     *
     * @return TicketsStats
     */
    public function setStatus(?string $status): TicketsStats
    {
        $this->status = $status;

        return $this;
    }

}
