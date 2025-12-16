<?php

declare(strict_types=1);

namespace App\Livewire\Forms;

use App\Enums\TicketStatuses;
use App\Enums\TicketTypes;
use App\Models\Companies;
use App\Models\Departments;
use App\Models\Employees;
use App\Models\Files;
use App\Models\Tickets;
use App\Models\User;
use App\Services\TicketsService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class RecurringTicketForm extends Form
{
    public ?Tickets $ticket = null;
    /**
     * @var Departments[]|Collection|null
     */
    protected array|Collection|null $departments = null;
    /**
     * @var User[]|Collection|null
     */
    protected array|Collection|null $assignees = null;
    /**
     * @var array|Collection|Files[]|null
     */
    public array|Collection|null $attachments = null;
    /**
     * @var array|Collection|Files[]|null
     */
    public array|Collection|null $comments = null;
    public ?Employees $supervisor = null;
    public ?Companies $company = null;
    #[Validate('required|string')]
    public ?string $priority = null;
    #[Validate('required|string')]
    public ?string $title = null;
    #[Validate('required|string')]
    public ?string $due_date = null;
    #[Validate('nullable|string')]
    public ?string $remind_date = null;
    #[Validate('required|string')]
    public ?string $status = TicketStatuses::OPEN;
    #[Validate('required|integer')]
    public ?int $supervisor_id = null;
    #[Validate('nullable|integer')]
    public ?int $company_id = null;
    #[Validate('required|array')]
    public ?array $departments_id = null;
    #[Validate('required|array')]
    public ?array $assignees_id = null;
    #[Validate('required|string')]
    public ?string $content = null;
    #[Validate('required|integer')]
    public ?int $recurrence = 1;
    #[Validate('required|string')]
    public ?string $recurring_date = null;
    #[Validate('required|string')]
    public ?string $type = null;
    public ?bool $infinite = false;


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
     * @return RecurringTicketForm
     */
    public function setDueDate(?string $due_date): RecurringTicketForm
    {
        $this->due_date = $due_date;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getPriority(): ?string
    {
        return $this->priority;
    }

    /**
     * @param string|null $priority
     *
     * @return RecurringTicketForm
     */
    public function setPriority(?string $priority): RecurringTicketForm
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
     * @return RecurringTicketForm
     */
    public function setTitle(?string $title): RecurringTicketForm
    {
        $this->title = $title;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRemindDate(): ?string
    {
        return $this->remind_date;
    }

    /**
     * @param string|null $remind_date
     *
     * @return RecurringTicketForm
     */
    public function setRemindDate(?string $remind_date): RecurringTicketForm
    {
        $this->remind_date = $remind_date;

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
     * @return RecurringTicketForm
     */
    public function setStatus(?string $status): RecurringTicketForm
    {
        $this->status = $status;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getContent(): ?string
    {
        return $this->content;
    }

    /**
     * @param string|null $content
     *
     * @return RecurringTicketForm
     */
    public function setContent(?string $content): RecurringTicketForm
    {
        $this->content = $content;

        return $this;
    }

    /**
     * @return string|null
     */
    public function getRecurringDate(): ?string
    {
        return $this->recurring_date;
    }

    /**
     * @param string|null $recurring_date
     *
     * @return RecurringTicketForm
     */
    public function setRecurringDate(?string $recurring_date): RecurringTicketForm
    {
        $this->recurring_date = $recurring_date;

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
     * @return RecurringTicketForm
     */
    public function setSupervisorId(?int $supervisor_id): RecurringTicketForm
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
     * @return RecurringTicketForm
     */
    public function setCompanyId(?int $company_id): RecurringTicketForm
    {
        $this->company_id = $company_id;

        return $this;
    }

    public function companyName(): ?string
    {
        return $this->company?->getName();
    }

    /**
     * @return array|null
     */
    public function getDepartmentsId(): ?array
    {
        return $this->departments_id;
    }

    /**
     * @param array|null $departments_id
     *
     * @return RecurringTicketForm
     */
    public function setDepartmentsId(?array $departments_id): RecurringTicketForm
    {
        $this->departments_id = $departments_id;

        return $this;
    }

    /**
     * @return array|null
     */
    public function getAssigneesId(): ?array
    {
        return $this->assignees_id;
    }

    /**
     * @param array|null $assignees_id
     *
     * @return RecurringTicketForm
     */
    public function setAssigneesId(?array $assignees_id): RecurringTicketForm
    {
        $this->assignees_id = $assignees_id;

        return $this;
    }

    /**
     * @return Tickets|null
     */
    public function getTicket(): ?Tickets
    {
        return $this->ticket;
    }

    /**
     * @param Tickets|null $ticket
     *
     * @return RecurringTicketForm
     */
    public function setTicket(?Tickets $ticket): RecurringTicketForm
    {
        $this->ticket = $ticket;

        return $this;
    }

    /**
     * @return Departments[]|Collection|null
     */
    public function getDepartments(): array|Collection|null
    {
        return $this->departments;
    }

    /**
     * @param Departments[]|Collection|null $departments
     *
     * @return RecurringTicketForm
     */
    public function setDepartments(array|Collection|null $departments): RecurringTicketForm
    {
        $this->departments = $departments;

        return $this;
    }

    /**
     * @return User[]|Collection|null
     */
    public function getAssignees(): array|Collection|null
    {
        return $this->assignees;
    }

    /**
     * @param User[]|Collection|null $assignees
     *
     * @return RecurringTicketForm
     */
    public function setAssignees(array|Collection|null $assignees): RecurringTicketForm
    {
        $this->assignees = $assignees;

        return $this;
    }

    /**
     * @return array|Collection|Files[]|null
     */
    public function getAttachments(): array|Collection|null
    {
        return $this->attachments;
    }

    /**
     * @param array|Collection|Files[]|null $attachments
     *
     * @return RecurringTicketForm
     */
    public function setAttachments(array|Collection|null $attachments): RecurringTicketForm
    {
        $this->attachments = $attachments;

        return $this;
    }

    /**
     * @return array|Collection|Files[]|null
     */
    public function getComments(): array|Collection|null
    {
        return $this->comments;
    }

    /**
     * @param array|Collection|Files[]|null $comments
     *
     * @return RecurringTicketForm
     */
    public function setComments(array|Collection|null $comments): RecurringTicketForm
    {
        $this->comments = $comments;

        return $this;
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
     * @return RecurringTicketForm
     */
    public function setSupervisor(?Employees $supervisor): RecurringTicketForm
    {
        $this->supervisor = $supervisor;

        return $this;
    }

    public function supervisorLabel(): ?string
    {
        return $this->supervisor?->label();
    }

    /**
     * @return Companies|null
     */
    public function getCompany(): ?Companies
    {
        return $this->company;
    }

    /**
     * @param Companies|null $company
     *
     * @return RecurringTicketForm
     */
    public function setCompany(?Companies $company): RecurringTicketForm
    {
        $this->company = $company;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getRecurrence(): ?int
    {
        return $this->recurrence;
    }

    /**
     * @param int|null $recurrence
     *
     * @return RecurringTicketForm
     */
    public function setRecurrence(?int $recurrence): RecurringTicketForm
    {
        $this->recurrence = $recurrence;

        return $this;
    }


    public function getDueDateTz(): string
    {
        if (empty($this->getDueDate())) {
            return '';
        }

        return Carbon::parse($this->getDueDate())->tz(config('app.timezone_display'))->format('Y-m-d H:i');
    }

    public function getRemindDateTz(): string
    {
        if (empty($this->getRemindDate())) {
            return '';
        }

        return Carbon::parse($this->getRemindDate())->tz(config('app.timezone_display'))->format('Y-m-d H:i');
    }

    public function getRecurringDateTz(): string
    {
        if (empty($this->getRecurringDate())) {
            return '';
        }

        return Carbon::parse($this->getRecurringDate())->tz(config('app.timezone_display'))->format('Y-m-d H:i');
    }

    /**
     * @return string|null
     */
    public function getType(): ?string
    {
        return $this->type;
    }

    /**
     * @param string|null $type
     *
     * @return RecurringTicketForm
     */
    public function setType(?string $type): RecurringTicketForm
    {
        $this->type = $type;

        return $this;
    }

    /**
     * @return bool
     */
    public function getInfinite(): bool
    {
        return $this->infinite;
    }

    /**
     * @param bool $infinite
     *
     * @return RecurringTicketForm
     */
    public function setInfinite(bool $infinite): RecurringTicketForm
    {
        $this->infinite = $infinite;

        return $this;
    }


    /**
     * @throws ValidationException|Throwable
     */
    public function store(): bool
    {
        $rules = [
            'title' => 'required|string',
            'content' => 'required|string',
            'due_date' => 'required|string',
            'recurring_date' => 'required_if:infinite,false|string|nullable',
            'remind_date' => 'nullable|string',
            'status' => 'required|string',
            'priority' => 'required|string',
            'supervisor_id' => 'required|integer',
            'company_id' => 'nullable|integer',
            'recurrence' => 'required|integer',
        ];

        if ($this->getInfinite() === true){
            $this->setRecurringDate(null);
        }

        $this->validate($rules);

        DB::beginTransaction();

        try {
            /** @var TicketsService $ticketsService */
            $ticketsService = app(TicketsService::class);

            $ticketParams = [
                'parent_id' => null,
                'title' => $this->getTitle(),
                'content' => $this->getContent(),
                'due_date' => Carbon::parse($this->getDueDate())->utc(),
                'recurring_date' => $this->getRecurringDate(),
                'remind_date' => Carbon::parse($this->getRemindDate())->utc(),
                'status' => $this->getStatus(),
                'priority' => $this->getPriority(),
                'recurrence' => $this->getRecurrence(),
                'type' => TicketTypes::RECURRING,
                'supervisor_id' => $this->getSupervisorId(),
                'company_id' => $this->getCompanyId(),
                'created_by' => auth()->id(),
            ];

            $ticketsService->createRecurringTicket(
                $ticketParams,
                $this->getDepartmentsId(),
                $this->getAssigneesId(),
                $this->getAttachments(),
                $this->getComments()
            );
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        DB::commit();
        $this->reset();

        return true;
    }

    public function update(): void
    {
        $rules = [
            'title' => 'required|string',
            'content' => 'required|string',
            'due_date' => 'required|string',
            'recurring_date' => 'nullable|string',
            'remind_date' => 'nullable|string',
            'status' => 'required|string',
            'priority' => 'required|string',
            'supervisor_id' => 'required|integer',
            'company_id' => 'nullable|integer',
            'recurrence' => 'required|integer',
        ];

        $this->validate($rules);

        /** @var TicketsService $ticketsService */
        $ticketsService = app(TicketsService::class);
        $params = [
            'title' => $this->getTitle(),
            'content' => $this->getContent(),
            'due_date' => Carbon::parse($this->getDueDate()),
            'recurring_date' => $this->getRecurringDate(),
            'remind_date' => Carbon::parse($this->getRemindDate()),
            'status' => $this->getStatus(),
            'priority' => $this->getPriority(),
            'supervisor_id' => $this->getSupervisorId(),
            'company_id' => $this->getCompanyId(),
            'recurrence' => $this->getRecurrence(),
            'created_by' => auth()->id(),
        ];

        $ticketsService->updateTicket(
            $this->ticket->getId(),
            $params,
            $this->getDepartmentsId(),
            $this->getAssigneesId(),
            $this->getAttachments(),
            $this->getComments()
        );

        $this->reset();
    }
}
