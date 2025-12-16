<?php

declare(strict_types=1);

namespace App\Livewire\Tickets;

use App\Models\Departments;
use App\Models\Employees;
use App\Repositories\DepartmentsRepository;
use App\Repositories\EmployeesRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;

class SearchTickets extends Component
{
    #[Url]
    public ?string $title = null;
    #[Url]
    public ?string $priority = null;
    #[Url]
    public ?int $department_id = null;
    #[Url]
    public ?string $status = null;
    #[Url]
    public ?int $assignee_id = null;
    #[Url]
    public ?int $created_by_id = null;
    #[Url]
    public ?string $due_date_range = null;
    #[Url]
    public ?string $created_at_date_range = null;
    #[Url]
    public ?Departments $department = null;

    public bool $closedTickets = false;

    public ?Employees $assignee = null;
    public ?Employees $createdBy = null;
    protected ?DepartmentsRepository $ticketDepartmentsRepository = null;
    protected ?EmployeesRepository $employeesRepository = null;

    public function __construct()
    {
        $this->ticketDepartmentsRepository = app(DepartmentsRepository::class);
        $this->employeesRepository = app(EmployeesRepository::class);
    }

    public function mount(): void
    {
        if ($this->getDepartmentId() !== null) {
            $this->setDepartment($this->ticketDepartmentsRepository->find($this->getDepartmentId()));
        }

        if ($this->getAssigneeId() !== null) {
            $this->setAssignee($this->employeesRepository->find($this->getAssigneeId()));
        }

        if ($this->getCreatedById() !== null) {
            $this->setCreatedBy($this->employeesRepository->find($this->getCreatedById()));
        }
    }

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/tickets.livewire.search-form', [
            'action' => 'search',
        ]);
    }

    #[On('tickets.search.change.department')]
    public function changeDepartment(?int $departmentId): void
    {
        $this->setDepartmentId($departmentId);
        $this->setDepartment($this->ticketDepartmentsRepository->find($departmentId));
        $this->skipRender();
    }

    #[On('tickets.search.change.status')]
    public function changeStatus(?string $status): void
    {
        $this->setStatus($status);
        $this->skipRender();
    }

    #[On('tickets.search.change.priority')]
    public function changePriority(?string $priority): void
    {
        $this->setPriority($priority);
        $this->skipRender();
    }

    #[On('tickets.search.change.assignee')]
    public function changeAssignee(?int $assigneeId): void
    {
        $this->setAssigneeId($assigneeId);
        $this->setAssignee($this->employeesRepository->find($assigneeId));
        $this->skipRender();
    }

    #[On('tickets.search.change.created_by')]
    public function changeCreatedBy(?int $createdById): void
    {
        $this->setCreatedById($createdById);
        $this->setCreatedBy($this->employeesRepository->find($createdById));
        $this->skipRender();
    }

    #[On('tickets.search.change.due-date-range')]
    public function changeDueDateRange(string $dueDateRange): void
    {
        $this->setDueDateRange($dueDateRange);
        $this->skipRender();
    }

    #[On('tickets.search.change.created_at-range')]
    public function changeCreatedAtRange(string $createdAtRange): void
    {
        $this->setCreatedAtDateRange($createdAtRange);
        $this->skipRender();
    }

    public function search(): void
    {
        $this->dispatch('tickets.search', $this->all());
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->dispatch('tickets.reset', $this->all());
    }

    public function getDepartmentId(): ?int
    {
        return $this->department_id;
    }

    public function setDepartment(?Departments $department = null): void
    {
        $this->department = $department;
    }

    public function getPriority(): ?string
    {
        return $this->priority;
    }

    public function setPriority(?string $priority): SearchTickets
    {
        $this->priority = $priority;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->title;
    }

    /**
     * @param string|null $title
     *
     * @return SearchTickets
     */
    public function setTitle(?string $title): SearchTickets
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return \App\Models\Employees|null
     */
    public function getAssignee(): ?Employees
    {
        return $this->assignee;
    }

    /**
     * @param \App\Models\Employees|null $assignee
     *
     * @return SearchTickets
     */
    public function setAssignee(?Employees $assignee): SearchTickets
    {
        $this->assignee = $assignee;

        return $this;
    }

    /**
     * @return Employees|null
     */
    public function getCreatedBy(): ?Employees
    {
        return $this->createdBy;
    }

    /**
     * @param Employees|null $createdBy
     *
     * @return SearchTickets
     */
    public function setCreatedBy(?Employees $createdBy): SearchTickets
    {
        $this->createdBy = $createdBy;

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
     * @return SearchTickets
     */
    public function setStatus(?string $status): SearchTickets
    {
        $this->status = $status;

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
     * @return SearchTickets
     */
    public function setAssigneeId(?int $assignee_id): SearchTickets
    {
        $this->assignee_id = $assignee_id;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getCreatedById(): ?int
    {
        return $this->created_by_id;
    }

    /**
     * @param int|null $created_by_id
     *
     * @return SearchTickets
     */
    public function setCreatedById(?int $created_by_id): SearchTickets
    {
        $this->created_by_id = $created_by_id;

        return $this;
    }

    public function getDepartment(): ?Departments
    {
        return $this->department;
    }

    public function getDepartmentName(): ?string
    {
        return $this->department?->getName();
    }

    public function getDueDateRange(): ?string
    {
        return $this->due_date_range;
    }

    public function setDepartmentId(?int $department_id): SearchTickets
    {
        $this->department_id = $department_id;

        return $this;
    }

    public function setDueDateRange(?string $due_date_range): SearchTickets
    {
        $this->due_date_range = $due_date_range;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getCreatedAtDateRange(): ?string
    {
        return $this->created_at_date_range;
    }

    /**
     * @param string|null $created_at_date_range
     *
     * @return SearchTickets
     */
    public function setCreatedAtDateRange(?string $created_at_date_range): SearchTickets
    {
        $this->created_at_date_range = $created_at_date_range;

        return $this;
    }
}
