<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\ContactTypes;
use App\Enums\NotificationTypes;
use App\Factory\NotificationFactory;
use App\Models\Comments;
use App\Models\Employees;
use App\Models\Notifications;
use App\Models\Tickets;
use App\Repositories\NotificationsRepository;
use App\Repositories\TicketsRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Log;
use Throwable;

class NotificationsService
{
    public function __construct(
        private readonly NotificationFactory $factory,
        private readonly NotificationsRepository $notificationsRepository,
        private readonly TicketsRepository $ticketsRepository
    ) {
    }

    public function notify(Notifications $notification): void
    {
        try {
            $notificationInstance = $this->factory->build($notification);
            $notification->notify($notificationInstance);
        } catch (Throwable $exception) {
            if (app()->bound('sentry')) {
                app('sentry')->captureException($exception);
            }

            throw $exception;
        }
    }

    public function ticketExpiredNotification(Tickets $ticket): void
    {
        try {

            $this->notifyAssignees($ticket, NotificationTypes::TICKET_EXPIRED);

            if ($ticket->assignedTo->doesntContain($ticket->supervisor)) {
                $this->notifySupervisor($ticket, NotificationTypes::TICKET_EXPIRED);
            }
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function ticketAssignedNotification(Tickets $ticket): void
    {
        try {
            $this->notifyAssignees($ticket, NotificationTypes::TICKET_ASSIGNED, true);

            if ($ticket->assignedTo->doesntContain($ticket->supervisor)) {
                $this->notifySupervisor($ticket, NotificationTypes::TICKET_ASSIGNED, true);
            }
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function createdCommentNotification(Tickets $ticket, Comments $comment): void
    {
        foreach ($ticket->assignedTo as $assignee) {
            $this->notificationsRepository->insert(
                type:        NotificationTypes::TICKET_COMMENT_CREATED,
                contactType: ContactTypes::EMAIL,
                contact:     $assignee->getEmail(),
                user:        Auth::user()?->getId(),
                ticketId:    $ticket->getId(),
                employeeId:  $assignee->getId(),
                commentId:   $comment->getId(),
            );
        }

        if ($ticket->assignedTo->doesntContain($ticket->supervisor)) {
            $this->notificationsRepository->insert(
                type:        NotificationTypes::TICKET_COMMENT_CREATED,
                contactType: ContactTypes::EMAIL,
                contact:     $ticket->supervisor->getEmail(),
                user:        Auth::user()?->getId(),
                ticketId:    $ticket->getId(),
                employeeId:  $ticket->getSupervisorId(),
                commentId:   $comment->getId(),
            );
        }
    }

    public function supervisorAssignedNotification(Tickets $ticket): void
    {
        try {
            $this->notifySupervisor($ticket, NotificationTypes::SUPERVISOR_ASSIGNED);
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function ticketResolvedNotification(Tickets $ticket): void
    {
        try {
            $this->notifyAssignees($ticket, NotificationTypes::TICKET_RESOLVED);

            if ($ticket->assignedTo->doesntContain($ticket->supervisor)) {
                $this->notifySupervisor($ticket, NotificationTypes::TICKET_RESOLVED);
            }
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function dueDateChangedNotification(Tickets $ticket): void
    {
        try {
            $this->notifyAssignees($ticket, NotificationTypes::DUE_DATE_CHANGED);

            if ($ticket->assignedTo->doesntContain($ticket->supervisor)) {
                $this->notifySupervisor($ticket, NotificationTypes::DUE_DATE_CHANGED);
            }
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function createTicketReminder(Tickets $ticket): void
    {
        try {
            $this->notifyAssignees($ticket, NotificationTypes::TASK_REMINDER, true);

            if ($ticket->assignedTo->doesntContain($ticket->supervisor)) {
                $this->notifySupervisor($ticket, NotificationTypes::TASK_REMINDER, true);
            }
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function updateTicketReminder(Tickets $ticket, Carbon $remindDate): void
    {
        try {
            foreach ($ticket->reminders as $remider) {
                $remider->setRemindDate($remindDate);
                $remider->save();
            }
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function recurringTicketCreatedNotification(Tickets $ticket): void
    {
        try {
            $this->notifyAssignees($ticket, NotificationTypes::RECURRING_TICKET_CREATED, true);

            if ($ticket->assignedTo->doesntContain($ticket->supervisor)) {
                $this->notifySupervisor($ticket, NotificationTypes::RECURRING_TICKET_CREATED);
            }
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    private function notifyAssignees(Tickets $ticket, string $notificationType, bool $onlyOnce = false): void
    {
        foreach ($ticket->assignedTo as $assignee) {
            if ($onlyOnce) {
                $notification = $this->notificationsRepository->findByTicketAndEmployee(
                    $ticket->getId(),
                    $assignee->getId(),
                    $notificationType
                );

                if ($notification instanceof Notifications) {
                    continue;
                }
            }

            $this->notificationsRepository->insert(
                type:        $notificationType,
                contactType: ContactTypes::EMAIL,
                contact:     $assignee->getEmail(),
                user:        Auth::user()?->getId(),
                remindDate:  $ticket->getRemindDate() ?? null,
                ticketId:    $ticket->getId(),
                employeeId:  $assignee->getId(),
            );
        }
    }

    private function notifySupervisor(Tickets $ticket, string $notificationType, bool $onlyOnce = false): void
    {
        if ($onlyOnce) {
            $notification = $this->notificationsRepository->findByTicketAndEmployee(
                $ticket->getId(),
                $ticket->getSupervisorId(),
                $notificationType
            );

            if ($notification instanceof Notifications) {
                return;
            }
        }

        $this->notificationsRepository->insert(
            type:        $notificationType,
            contactType: ContactTypes::EMAIL,
            contact:     $ticket->supervisor->getEmail(),
            user:        Auth::user()?->getId(),
            remindDate:  $ticket->getRemindDate() ?? null,
            ticketId:    $ticket->getId(),
            employeeId:  $ticket->getSupervisorId(),
        );
    }

    public function deadlineExtensionRequest(Tickets $ticket, $due_date): void
    {
        try {
            $this->notificationsRepository->insert(
                type:        NotificationTypes::EXTEND_TICKET_DEADLINE,
                contactType: ContactTypes::EMAIL,
                contact:     $ticket->supervisor->getEmail(),
                content:     $due_date,
                user:        auth()->id(),
                ticketId:    $ticket->getId(),
                employeeId:  $ticket->getSupervisorId(),
            );
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function deadlineExtensionDecline(Notifications $notification): void
    {
        try {
            $this->notifyAssignees(
                ticket:           $notification->ticket,
                notificationType: NotificationTypes::TICKET_DEADLINE_DECLINED,
                onlyOnce:         true
            );
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function migrateNotification(?Collection $notifications = null): void
    {
        try {
            $notifications->each(function ($notification) {
                $type = $notification['type'];
                $content = json_encode($notification['content']);

                if ($this->isAssigneeNotificationType($type)) {
                    $this->notifyAssigneesAboutTicketMigration($notification, $content);
                } elseif ($type === NotificationTypes::TICKET_MIGRATION_SUPERVISOR) {
                    $this->notifySupervisorsAboutTicketMigration($notification);
                }
            });
        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    public function ticketStatusRequestNotification(Tickets $ticket): void
    {
        try {
            $this->notifyAssignees($ticket, NotificationTypes::TICKET_STATUS_REQUEST);

        } catch (Throwable $exception) {
            $this->handleException($exception);
        }
    }

    private function handleException(Throwable $exception): void
    {
        if (app()->bound('sentry')) {
            app('sentry')->captureException($exception);
        }

        Log::error($exception->getMessage());
    }

    private function isAssigneeNotificationType(string $type): bool
    {
        return in_array($type, [
            NotificationTypes::TICKET_MIGRATION_TO_EMPLOYEE,
            NotificationTypes::TICKET_MIGRATION_FROM_EMPLOYEE,
        ]);
    }

    private function notifyAssigneesAboutTicketMigration(array $notification, string $content): void
    {
        $employeeData = $notification['employee'] ?? null;

        if ($employeeData instanceof Employees) {
            $this->notificationsRepository->insert(
                type:        $notification['type'],
                contactType: ContactTypes::EMAIL,
                contact:     $employeeData->getEmail(),
                content:     $content,
                user:        Auth::user()?->getId(),
                employeeId:  $employeeData->getId(),
            );
        }
    }

    private function notifySupervisorsAboutTicketMigration(array $notification): void
    {
        $notificationData = $notification['content'];
        $ticketIds = $notificationData['ticket_ids'];
        $fromEmployeeId = $notificationData['from_employee_id'] ?? null;
        $toEmployeeId = $notificationData['to_employee_id'] ?? null;
        $tickets = $this->ticketsRepository->findByIds($ticketIds);

        $tickets->groupBy(fn($ticket) => $ticket->getSupervisor()?->getId())
            ->each(function ($groupedTickets, $supervisorId) use ($notificationData, $fromEmployeeId, $toEmployeeId) {
                if ($supervisorId === null || $supervisorId == $fromEmployeeId || $supervisorId == $toEmployeeId) {
                    return;
                }

                $supervisor = $groupedTickets->first()->getSupervisor();
                $groupedTicketIds = $groupedTickets->pluck('id')->toArray();

                $this->notificationsRepository->insert(
                    type:         NotificationTypes::TICKET_MIGRATION_SUPERVISOR,
                    contactType:  ContactTypes::EMAIL,
                    contact:      $supervisor->getEmail(),
                    content:      json_encode(
                                      [
                                          'ticket_ids' => $groupedTicketIds,
                                          'from_employee_id' => $notificationData['from_employee_id'] ?? null,
                                          'to_employee_id' => $notificationData['to_employee_id'] ?? null,
                                      ]
                                  ),
                    user:         Auth::user()?->getId(),
                    supervisorId: $supervisorId,
                );
            });
    }
}
