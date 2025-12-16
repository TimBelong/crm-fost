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

class TicketForm extends Form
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
     * @return TicketForm
     */
    public function setDueDate(?string $due_date): TicketForm
    {
        $this->due_date = $due_date;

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
     * @return TicketForm
     */
    public function setRemindDate(?string $remind_date): TicketForm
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
     * @return TicketForm
     */
    public function setStatus(?string $status = null): TicketForm
    {
        $this->status = $status;

        return $this;
    }

    public function getSupervisorId(): ?int
    {
        return $this->supervisor_id;
    }

    public function setSupervisorId(?int $supervisor_id): TicketForm
    {
        $this->supervisor_id = $supervisor_id;

        return $this;
    }

    public function getCompanyId(): ?int
    {
        return $this->company_id;
    }

    public function setCompanyId(?int $company_id): TicketForm
    {
        $this->company_id = $company_id;

        return $this;
    }

    public function getSupervisor(): ?Employees
    {
        return $this->supervisor;
    }

    public function getCompany(): ?Companies
    {
        return $this->company;
    }

    public function getSupervisorName(): ?string
    {
        return $this->supervisor?->getFirstName();
    }

    public function supervisorLabel(): ?string
    {
        return $this->supervisor?->label();
    }

    public function companyName(): ?string
    {
        return $this->company?->getName();
    }

    public function setSupervisor(?Employees $supervisor): TicketForm
    {
        $this->supervisor = $supervisor;

        return $this;
    }

    public function setCompany(?Companies $company): TicketForm
    {
        $this->company = $company;

        return $this;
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
     * @return TicketForm
     */
    public function setDepartmentsId(?array $departments_id): TicketForm
    {
        $this->departments_id = $departments_id;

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
     * @return TicketForm
     */
    public function setPriority(?string $priority = null): TicketForm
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
     * @return TicketForm
     */
    public function setTitle(?string $title): TicketForm
    {
        $this->title = $title;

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
     * @return TicketForm
     */
    public function setContent(?string $content): TicketForm
    {
        $this->content = $content;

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
     * @return TicketForm
     */
    public function setTicket(?Tickets $ticket): TicketForm
    {
        $this->ticket = $ticket;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getDepartments(): array|Collection|null
    {
        return $this->departments;
    }

    /**
     * @param array|Collection|null $departments
     *
     * @return TicketForm
     */
    public function setDepartments(array|Collection|null $departments): TicketForm
    {
        $this->departments = $departments;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getAssignees(): array|Collection|null
    {
        return $this->assignees;
    }

    /**
     * @param array|Collection|null $assignees
     *
     * @return TicketForm
     */
    public function setAssignees(array|Collection|null $assignees): TicketForm
    {
        $this->assignees = $assignees;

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
     * @return TicketForm
     */
    public function setAssigneesId(?array $assignees_id): TicketForm
    {
        $this->assignees_id = $assignees_id;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getAttachments(): array|Collection|null
    {
        return $this->attachments;
    }

    /**
     * @param array|Collection|null $attachments
     *
     * @return TicketForm
     */
    public function setAttachments(array|Collection|null $attachments): TicketForm
    {
        $this->attachments = $attachments;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getComments(): array|Collection|null
    {
        return $this->comments;
    }

    /**
     * @param array|Collection|null $comments
     *
     * @return TicketForm
     */
    public function setComments(array|Collection|null $comments): TicketForm
    {
        $this->comments = $comments;

        return $this;
    }

    /**
     * @throws ValidationException|Throwable
     */
    public function store(): bool
    {
        $this->validate();

        DB::beginTransaction();

        try {
            /** @var TicketsService $ticketsService */
            $ticketsService = app(TicketsService::class);

            $ticketParams = [
                'title' => $this->getTitle(),
                'content' => $this->getContent(),
                'due_date' => Carbon::parse($this->getDueDate())->utc(),
                'remind_date' => Carbon::parse($this->getRemindDate())->utc(),
                'status' => $this->getStatus(),
                'priority' => $this->getPriority(),
                'supervisor_id' => $this->getSupervisorId(),
                'company_id' => $this->getCompanyId(),
                'type' => TicketTypes::SINGLE,
                'created_by' => auth()->id(),
            ];

            $ticketsService->createSingleTicket(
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

    public function update(): void
    {
        $rules = [
            'title' => 'required|string',
            'content' => 'required|string',
            'due_date' => 'required|string',
            'remind_date' => 'nullable|string',
            'status' => 'required|string',
            'priority' => 'required|string',
            'supervisor_id' => 'required|integer',
            'company_id' => 'nullable|integer',
        ];

        $this->validate($rules);

        /** @var TicketsService $ticketsService */
        $ticketsService = app(TicketsService::class);

        $params = [
            'title' => $this->getTitle(),
            'content' => $this->getContent(),
            'due_date' => Carbon::parse($this->getDueDate()),
            'remind_date' => Carbon::parse($this->getRemindDate()),
            'status' => $this->getStatus(),
            'priority' => $this->getPriority(),
            'supervisor_id' => $this->getSupervisorId(),
            'company_id' => $this->getCompanyId(),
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

    public function sendDeadlineExtensionRequest(Tickets $ticket): void
    {
        $rules = [
            'due_date' => 'required|string',
        ];

        $this->validate($rules);

        /** @var TicketsService $ticketsService */
        $ticketsService = app(TicketsService::class);

        $ticketsService->sendDeadlineExtensionRequest($ticket, $this->getDueDate());
    }
}
