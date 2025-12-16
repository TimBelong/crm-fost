<?php

declare(strict_types=1);

namespace App\Factory;

use App\Enums\NotificationTypes;
use App\Models\Notifications;
use App\Notifications\ExtendTicketDueDateRequestNotification;
use App\Notifications\MigrateFIlesToAws;
use App\Notifications\OrderWorkStatusChanged;
use App\Notifications\MissingBranchCoordinatesNotification;
use App\Notifications\RecurringTicketCreatedNotification;
use App\Notifications\SendEmployeeWelcomeNotification;
use App\Notifications\SupervisorAssignedNotification;
use App\Notifications\TicketCreatedNotification;
use App\Notifications\TicketCommentCreated;
use App\Notifications\TicketDueDateChangedNotification;
use App\Notifications\TicketDeadlineDecline;
use App\Notifications\TicketExpiredNotification;
use App\Notifications\TicketMigrationAssigneeNotification;
use App\Notifications\TicketMigrationSourceNotification;
use App\Notifications\TicketMigrationSupervisorNotification;
use App\Notifications\TicketResolvedNotification;
use App\Notifications\TicketsReminderNotification;
use App\Notifications\TicketStatusRequestNotification;
use App\Notifications\WorkCompletedNotification;
use App\Notifications\WorkStartedNotification;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use App\Repositories\VisitsScheduleRepository;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Notification;

class NotificationFactory
{
    public function __construct(
        protected VisitsScheduleRepository $visitsScheduleRepository,
        protected EmployeesRepository $employeesRepository,
        protected TicketsRepository $ticketsRepository
    ) {
    }

    public function build(Notifications $notification): Mailable|Notification|ShouldQueue
    {
        return match ($notification->getType()) {
            NotificationTypes::WORK_STARTED => app(WorkStartedNotification::class, ['notification' => $notification]),
            NotificationTypes::WORK_FINISHED => app(WorkCompletedNotification::class, ['notification' => $notification]),
            NotificationTypes::TICKET_ASSIGNED => app(TicketCreatedNotification::class, ['notification' => $notification]),
            NotificationTypes::SUPERVISOR_ASSIGNED => app(SupervisorAssignedNotification::class, ['notification' => $notification]),
            NotificationTypes::EMPLOYEE_CREATED => app(SendEmployeeWelcomeNotification::class, ['notification' => $notification]),
            NotificationTypes::TASK_REMINDER => app(TicketsReminderNotification::class, ['notification' => $notification]),
            NotificationTypes::TICKET_RESOLVED => app(TicketResolvedNotification::class, ['notification' => $notification]),
            NotificationTypes::DUE_DATE_CHANGED => app(TicketDueDateChangedNotification::class, ['notification' => $notification]),
            NotificationTypes::TICKET_COMMENT_CREATED => app(TicketCommentCreated::class, ['notification' => $notification]),
            NotificationTypes::TICKET_EXPIRED => app(TicketExpiredNotification::class, ['notification' => $notification]),
            NotificationTypes::EXTEND_TICKET_DEADLINE => app(ExtendTicketDueDateRequestNotification::class, ['notification' => $notification]),
            NotificationTypes::TICKET_DEADLINE_DECLINED => app(TicketDeadlineDecline::class, ['notification' => $notification]),
            NotificationTypes::TICKET_MIGRATION_TO_EMPLOYEE => app(TicketMigrationAssigneeNotification::class, ['notification' => $notification]),
            NotificationTypes::TICKET_MIGRATION_FROM_EMPLOYEE => app(TicketMigrationSourceNotification::class, ['notification' => $notification]),
            NotificationTypes::TICKET_MIGRATION_SUPERVISOR => app(TicketMigrationSupervisorNotification::class, ['notification' => $notification]),
            NotificationTypes::TICKET_STATUS_REQUEST => app(TicketStatusRequestNotification::class, ['notification' => $notification]),
            NotificationTypes::RECURRING_TICKET_CREATED =>app(RecurringTicketCreatedNotification::class, ['notification' => $notification]),
            NotificationTypes::WORK_STATUS_CHANGED =>app(OrderWorkStatusChanged::class, ['notification' => $notification]),
            NotificationTypes::MISSING_BRANCH_COORDINATES =>app(MissingBranchCoordinatesNotification::class, ['notification' => $notification]),
            NotificationTypes::MIGRATE_FILES_TO_AWS =>app(MigrateFIlesToAws::class, ['notification' => $notification]),
            default => throw new Exception('Unknown notification type'),
        };
    }
}