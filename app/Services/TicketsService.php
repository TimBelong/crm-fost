<?php

declare(strict_types=1);

namespace App\Services;

use App\DataObjects\TicketsStatsDto;
use App\Enums\NotificationTypes;
use App\Enums\TicketStatuses;
use App\Exceptions\Services\Tickets\NotTicketsForMigrationException;
use App\Models\Employees;
use App\Models\Notifications;
use App\Models\Tickets;
use App\Repositories\TicketsRepository;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class TicketsService
{
    public function __construct(
        private readonly ?NotificationsService $notificationsService = null,
        private readonly ?TicketsRepository $ticketsRepository = null,
    ) {
    }

    public function ticketsStats(
        ?int $supervisorId = null,
        ?int $assigneeId = null,
        ?int $companyId = null,
        ?int $departmentId = null,
        ?int $creatorId = null,
        ?string $status = null
    ): TicketsStatsDto {
        $totalTickets = $this->ticketsRepository->getTicketsStats(
            supervisorId: $supervisorId,
            assigneeId:   $assigneeId,
            companyId:    $companyId,
            departmentId: $departmentId,
            creatorId:    $creatorId,
            status:       $status
        );

        $openTickets = $this->ticketsRepository->getTicketsStats(
            statusName:   TicketStatuses::OPEN,
            supervisorId: $supervisorId,
            assigneeId:   $assigneeId,
            companyId:    $companyId,
            departmentId: $departmentId,
            creatorId:    $creatorId,
            status:       $status
        );

        $inProgressTickets = $this->ticketsRepository->getTicketsStats(
            statusName:   TicketStatuses::IN_PROGRESS,
            supervisorId: $supervisorId,
            assigneeId:   $assigneeId,
            companyId:    $companyId,
            departmentId: $departmentId,
            creatorId:    $creatorId,
            status:       $status
        );

        $resolvedTickets = $this->ticketsRepository->getTicketsStats(
            statusName:   TicketStatuses::RESOLVED,
            supervisorId: $supervisorId,
            assigneeId:   $assigneeId,
            companyId:    $companyId,
            departmentId: $departmentId,
            creatorId:    $creatorId,
            status:       $status
        );

        $closedTickets = $this->ticketsRepository->getTicketsStats(
            statusName:   TicketStatuses::CLOSED,
            supervisorId: $supervisorId,
            assigneeId:   $assigneeId,
            companyId:    $companyId,
            departmentId: $departmentId,
            creatorId:    $creatorId,
            status:       $status
        );

        $expiredTickets = $this->ticketsRepository->getTicketsStats(
            supervisorId: $supervisorId,
            assigneeId:   $assigneeId,
            companyId:    $companyId,
            departmentId: $departmentId,
            creatorId:    $creatorId,
            isExpired:    true,
            status:       $status
        );

        return new TicketsStatsDto(
            totalTickets:      $totalTickets,
            openTickets:       $openTickets,
            inProgressTickets: $inProgressTickets,
            resolvedTickets:   $resolvedTickets,
            closedTickets:     $closedTickets,
            expiredTickets:    $expiredTickets
        );
    }

    public function updateStatus(int $ticketId, string $status): bool
    {
        $ticket = $this->ticketsRepository->find($ticketId);

        if ($ticket instanceof Tickets === false) {
            return false;
        }

        if ($ticket->isStatusChanged($status) === false) {
            return false;
        }

        $result = $this->ticketsRepository->updateStatus($ticketId, $status);
        $this->ticketsRepository->syncStatusDates($ticket->getId());

        if ($status === TicketStatuses::RESOLVED && $result) {
            $this->notificationsService->ticketResolvedNotification($ticket);
        }

        if ($status === TicketStatuses::EXPIRED && $result) {
            $this->notificationsService->ticketExpiredNotification($ticket);
        }

        if ($ticket->isRecurring() && $ticket->isParent()) {
            if ($status === TicketStatuses::CLOSED) {
                $ticket->activeChildren()->update(
                    [
                        'status' => TicketStatuses::CLOSED,
                    ]
                );
            }
        }

        return $result;
    }

    public function updateTicket(
        int $ticketId,
        array $params,
        ?array $departmentsId = [],
        ?array $assigneesId = [],
        array|Collection|null $attachments = [],
        array|Collection|null $comments = []
    ): void {
        $currentTicket = $this->ticketsRepository->find($ticketId);

        $updatedTicket = $this->ticketsRepository->updateWithRelations(
            $ticketId,
            $params,
            $departmentsId,
            $assigneesId,
            $attachments,
            $comments
        );

        if ($currentTicket->isDueDateChanged(Arr::get($params, 'due_date'))) {
            if ($currentTicket->isExpired() && Arr::get($params, 'due_date') > Carbon::now()) {
                $currentTicket->setExpired(false);
                $currentTicket->save();
            }
            $this->notificationsService->dueDateChangedNotification($updatedTicket);
        }

        $this->notificationsService->ticketAssignedNotification($updatedTicket);

        if ($currentTicket->isRemindDateChanged(Arr::get($params, 'remind_date'))) {
            $this->notificationsService->updateTicketReminder($updatedTicket, Arr::get($params, 'remind_date'));
        }

        if ($currentTicket->isSupervisorChanged(Arr::get($params, 'supervisor_id'))) {
            $this->notificationsService->supervisorAssignedNotification($updatedTicket);
        }

        if ($currentTicket->isStatusChanged(Arr::get($params, 'status'))) {
            if ($updatedTicket->isResolved()) {
                $this->notificationsService->ticketResolvedNotification($updatedTicket);
                $this->ticketsRepository->syncStatusDates($updatedTicket->getId());
            }

            if ($updatedTicket->getExpired()) {
                $this->notificationsService->ticketExpiredNotification($updatedTicket);
            }

            if ($updatedTicket->isRecurring() && $updatedTicket->isParent()) {
                if ($updatedTicket->isClosed()) {
                    $updatedTicket->activeChildren()->update(
                        [
                            'status' => TicketStatuses::CLOSED,
                        ]
                    );
                }
            }
        }
    }

    public function createSingleTicket(
        array $params,
        ?array $departmentsId = [],
        ?array $assigneesId = [],
        array|Collection|null $attachments = [],
        array|Collection|null $comments = []
    ): Tickets {
        $ticket = $this->ticketsRepository->insert(
            $params,
            $departmentsId,
            $assigneesId,
            $attachments,
            $comments
        );

        $this->notificationsService->ticketAssignedNotification($ticket);
        $this->notificationsService->createTicketReminder($ticket);

        return $ticket;
    }

    public function createRecurringTicket(
        array $params,
        ?array $departmentsId = [],
        ?array $assigneesId = [],
        array|Collection|null $attachments = [],
        array|Collection|null $comments = []
    ): void {
        $parentTicket = $this->ticketsRepository->insert(
            $params,
            $departmentsId,
            $assigneesId,
            $attachments,
            $comments
        );

        $newTicket = $this->ticketsRepository->insert(
            array_merge($params, [
                'parent_id' => $parentTicket->getId(),
                'due_date' => $parentTicket->getDueDate(),
            ]),
            $departmentsId,
            $assigneesId,
            $attachments,
            $comments
        );

        $this->notificationsService->recurringTicketCreatedNotification($newTicket);
    }

    public function sendDeadlineExtensionRequest(Tickets $ticket, $due_date): void
    {
        $this->notificationsService->deadlineExtensionRequest($ticket, $due_date);
    }

    public function deadlineExtensionApprove(Notifications $notification): Tickets
    {
        $currentTicket = $this->ticketsRepository->find($notification->getTicketId());
        if ($notification->ticket instanceof Tickets) {
            $notification->ticket->setDueDate(Carbon::parse($notification->getContent()));
            $notification->ticket->save();
        }

        if ($currentTicket->isDueDateChanged($notification->ticket->getDueDate())) {
            $this->notificationsService->dueDateChangedNotification($notification->ticket);
        }

        return $notification->ticket;
    }

    /**
     * @param Employees  $fromEmployee
     * @param Employees  $toEmployee
     * @param Collection $tickets
     *
     * @return void
     * @throws NotTicketsForMigrationException
     */
    public function migrate(
        Employees $fromEmployee,
        Employees $toEmployee,
        Collection $tickets,
    ): void {
        $ticketIds = $tickets->pluck('id');

        if ($ticketIds->isEmpty()) {
            throw new NotTicketsForMigrationException(__('No tickets found for migration'));
        }

        $notifications = collect(
            [
                [
                    'type' => NotificationTypes::TICKET_MIGRATION_TO_EMPLOYEE,
                    'employee' => $toEmployee,
                    'content' => [
                        'from_employee_id' => $fromEmployee->getId(),
                        'ticket_ids' => $ticketIds->toArray(),
                    ],
                ],
                [
                    'type' => NotificationTypes::TICKET_MIGRATION_FROM_EMPLOYEE,
                    'employee' => $fromEmployee,
                    'content' => [
                        'to_employee_id' => $toEmployee->getId(),
                        'ticket_ids' => $ticketIds->toArray(),
                    ],
                ],
                [
                    'type' => NotificationTypes::TICKET_MIGRATION_SUPERVISOR,
                    'content' => [
                        'from_employee_id' => $fromEmployee->getId(),
                        'to_employee_id' => $toEmployee->getId(),
                        'ticket_ids' => $ticketIds->toArray(),
                    ],
                ],
            ]
        );

        $fromEmployee->assignedTo()->detach($ticketIds);
        $toEmployee->assignedTo()->attach($ticketIds);

        $this->notificationsService->migrateNotification($notifications);
    }

    public function generateRecurringChild(Tickets $parentTicket, Tickets $lastChildTicket): void
    {
        $remindDifference = $parentTicket->getRemindDate()->diffInDays($parentTicket->getDueDate());
        $newDueDate = Carbon::parse($lastChildTicket->getDueDate())->addDays($parentTicket->recurrence);

        $params = array_merge(
            $parentTicket->toArray(),
            [
                'parent_id' => $parentTicket->getId(),
                'due_date' => $newDueDate,
                'remind_date' => $newDueDate->copy()->subDays($remindDifference),
            ]
        );

        $ticket = $this->ticketsRepository->insert(
            $params,
            $parentTicket->departments()->get()->toArray(),
            $parentTicket->assignedTo()->get()->toArray(),
            $parentTicket->attachments,
            $parentTicket->comments
        );

        $this->notificationsService->createTicketReminder($ticket);
    }

    public function checkParentTicketUpdates(Tickets $parentTicket): void
    {
        $children = $parentTicket->activeChildren(sort: 'asc')->get();
        $firstTicket = $children->shift();

        if ($firstTicket instanceof Tickets) {
            $currentDueDate = Carbon::parse($firstTicket->getDueDate());
            foreach ($children as $child) {
                $currentDueDate = $currentDueDate->addDays($parentTicket->recurrence);
                $child->update(
                    [
                        'recurrence' => $parentTicket->getRecurrence(),
                        'due_date' => $currentDueDate,
                        'expired' => $currentDueDate->isPast(),
                    ]
                );
            }
        }
    }
}
