<?php

namespace App\Livewire\Tickets\Recurring\Components;

use App\Factory\RepositoryFactory;
use App\Livewire\Forms\RecurringTicketForm;
use App\Models\Comments;
use App\Models\Files;
use App\Models\Tickets;
use App\Repositories\AuditLogsRepository;
use App\Repositories\CommentsRepository;
use App\Repositories\CompaniesRepository;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use App\Services\NotificationsService;
use App\Services\TicketsService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Throwable;

class RecurringTicketComponent extends Component
{
    public RecurringTicketForm $form;
    public ?Files $file = null;
    /**
     * @var Collection|null $attachments
     */
    public Collection|null $attachments = null;
    /**
     * @var Collection|null $comments
     */
    public Collection|null $comments = null;
    public ?Tickets $ticket = null;
    #[Url]
    public string $activeTab = 'kt_tab_pane_1';
    public Collection|array|null $logs = [];
    public ?int $fileCounter = 0;
    protected ?CommentsRepository $commentsRepository = null;
    protected ?EmployeesRepository $employeesRepository = null;
    protected ?CompaniesRepository $companiesRepository = null;
    protected ?NotificationsService $notificationsService = null;
    protected ?TicketsRepository $ticketsRepository = null;
    protected ?TicketsService $ticketsService = null;
    protected ?AuditLogsRepository $auditLogsRepository = null;

    public function __construct()
    {
        $this->commentsRepository = app(CommentsRepository::class);
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->companiesRepository = app(CompaniesRepository::class);
        $this->notificationsService = app(NotificationsService::class);
        $this->ticketsRepository = app(TicketsRepository::class);
        $this->ticketsService = app(TicketsService::class);
        $this->auditLogsRepository = app(AuditLogsRepository::class);
    }

    public function setActiveTab($tab): void
    {
        $this->activeTab = $tab;
    }

    #[On('tickets.change.content')]
    public function changeTicketContent(?string $content = null): void
    {
        $this->form->setContent($content);
        $this->skipRender();
    }

    #[On('tickets.change.due_date')]
    public function changeDueDate(?string $dueDate = null): void
    {
        if ($dueDate !== null) {
            $date = Carbon::parse($dueDate, config('app.timezone_display'))->utc()->format('Y-m-d H:i');
            $this->form->setDueDate($date);
        }
        $this->skipRender();
    }

    #[On('tickets.change.remind_date')]
    public function changeRemindDate(?string $reminder_date = null): void
    {
        if ($reminder_date !== null) {
            $date = Carbon::parse($reminder_date, config('app.timezone_display'))->utc()->format('Y-m-d H:i');
            $this->form->setRemindDate($date);
        }
        $this->skipRender();
    }

    public function changeInfinite(?bool $infinite = null): void
    {
        $this->form->setInfinite($infinite);
        if($infinite === true) {
            $this->form->setRecurringDate(null);
        }
    }

    #[On('tickets.change.recurring_date')]
    public function changeRecurringDate(?string $recurringDate = null): void
    {
        if ($recurringDate !== null) {
            $date = Carbon::parse($recurringDate, config('app.timezone_display'))->utc()->format('Y-m-d H:i');
            $this->form->setRecurringDate($date);
        }
        $this->skipRender();
    }

    #[On('tickets.change.recurrence')]
    public function changeRecurrence(?int $reccurence = null)
    {
        $this->form->setRecurrence($reccurence);
        $this->skipRender();
    }

    #[On('tickets.change.status')]
    public function changeStatus(?string $status = null): void
    {
        $this->form->setStatus($status);
    }

    #[On('tickets.change.supervisor_id')]
    public function changeSupervisorID(?int $supervisorId = null): void
    {
        $this->form->setSupervisorId($supervisorId);
        $this->form->setSupervisor($this->employeesRepository->find($supervisorId));
        $this->skipRender();
    }

    #[On('tickets.change.company_id')]
    public function changeCompanyId(?int $companyId = null): void
    {
        if ($companyId === 0) {
            $companyId = null;
        }

        $this->form->setCompanyId($companyId);
        $this->form->setCompany($this->companiesRepository->find($companyId));
        $this->skipRender();
    }

    #[On('tickets.change.departments')]
    public function changeDepartments(?int $departmentId = null, ?string $departmentName = null): void
    {
        $formDepartments = $this->form->getDepartmentsId() ?? [];
        $this->form->setDepartmentsId(selectItems($departmentId, $departmentName, $formDepartments));
        $this->skipRender();
    }

    #[On('tickets.unselect.departments')]
    public function unselectDepartments(?int $departmentId = null): void
    {
        $formDepartments = $this->form->getDepartmentsId() ?? [];
        $this->form->setDepartmentsId(unselectItems($departmentId, $formDepartments));
        $this->skipRender();
    }

    #[On('tickets.change.priority')]
    public function changePriority(?string $priority = null)
    {
        $this->form->setPriority($priority);
        $this->skipRender();
    }

    #[On('tickets.change.assignees')]
    public function changeAssignee(?int $assgneeId = null, ?string $assigneeName = null)
    {
        $formAssignees = $this->form->getAssigneesId() ?? [];
        $this->form->setAssigneesId(selectItems($assgneeId, $assigneeName, $formAssignees));
        $this->skipRender();
    }

    #[On('tickets.unselect.assignees')]
    public function unselectAssignee(?int $assigneeId = null)
    {
        $formAssignees = $this->form->getAssigneesId() ?? [];
        $this->form->setAssigneesId(unselectItems($assigneeId, $formAssignees));
        $this->skipRender();
    }

    #[On('tickets.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        if ($this->ticket instanceof Tickets === true) {
            $file->setRelationId($this->ticket->getId());
            $file->setRelationType(Tickets::class);
            $file->save();
        }
        $this->addAttachment($file);
        $this->fileCounter = $this->attachments->count();
    }

    #[On('tickets.file.attachments.deleted')]
    public function deleteAttachment(int $fileId): void
    {
        $this->attachments = $this->attachments->filter(function (Files $file) use ($fileId) {
            return $file->getId() !== $fileId;
        });

        $factory = app(RepositoryFactory::class);
        $repository = $factory->build(Files::class);

        $repository->delete($fileId);
        $this->fileCounter = $this->attachments->count();
    }

    #[On('comments.added')]
    public function addNewComment(int $commentId): void
    {
        /** @var Comments $comment */
        $comment = $this->commentsRepository->find($commentId);
        $this->addComment($comment);
    }

    public function addAttachment(Files $file): void
    {
        if ($this->attachments === null) {
            $this->attachments = collect();
        }

        $this->attachments->prepend($file);
        $this->dispatch('file.attachments.uploaded', $file->getUuid());
    }

    public function addComment(Comments $comment): void
    {
        if ($this->comments === null) {
            $this->comments = collect();
        }

        $this->comments->prepend($comment);
    }

    public function sendStatusRequest(): void
    {
        try {
            if ($this->ticket instanceof Tickets === true) {
                $this->notificationsService->ticketStatusRequestNotification($this->ticket);
            }

            $this->dispatch('success', __('Request has been sent'));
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