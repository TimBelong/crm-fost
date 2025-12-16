<?php

namespace App\Console\Commands;

use App\Enums\ContactTypes;
use App\Enums\NotificationTypes;
use App\Models\Clients;
use App\Models\Employees;
use App\Models\Tickets;
use App\Models\VisitsSchedule;
use App\Repositories\NotificationsRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Auth;
use Throwable;

class NotificationTest extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:notification-test';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Notification test');
//        $this->ticketCreated();
//        $this->supervisorAssigned();
//        $this->taskReminder();
//        $this->ticketResolved();
//        $this->dueDateChanged();
//        $this->employeeCreated();
//        $this->ticketCommentAdded();
//        $this->ticketIsExpired();
        $this->extendDueDate();
//        $this->deadlineDeclined();
//        $this->ticketStatusRequest();
    }

    protected function workFinished(): void
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::WORK_FINISHED,
                contactType: ContactTypes::PUSH,
                contact:     'buga1234@gmail.com',
                content:     __('Work finished at :date', [
                                 'date' => now()->tz(config('app.timezone_display'))->format('d.m.Y H:i'),
                             ]),
                user:        74,
                clientId:    Clients::query()->first()?->getId(),
                visitId:     VisitsSchedule::query()->first()?->getId()
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function ticketCreated(): void
    {
        $this->info('Ticket created test');
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::TICKET_ASSIGNED,
                contactType: ContactTypes::EMAIL,
                contact:     'buga1234@gmail.com',
                content:     '',
                user:        1,
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId()
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function employeeCreated()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::EMPLOYEE_CREATED,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        74,
                employeeId:  Employees::query()
                                 ->where('employees.email', '=', 'bugaytimff@gmail.com')
                                 ->first()?->getId()
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function supervisorAssigned()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::SUPERVISOR_ASSIGNED,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        1,
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function ticketResolved()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::TICKET_RESOLVED,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function taskReminder()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::TASK_REMINDER,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function dueDateChanged()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::DUE_DATE_CHANGED,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function ticketCommentAdded()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::TICKET_COMMENT_CREATED,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function ticketIsExpired()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::TICKET_EXPIRED,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function extendDueDate()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::EXTEND_TICKET_DEADLINE,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    118,
                employeeId:  53,
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function deadlineDeclined()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::TICKET_DEADLINE_DECLINED,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }

    protected function ticketStatusRequest()
    {
        try {
            $notificationRepository = app(NotificationsRepository::class);
            $notificationRepository->insert(
                type:        NotificationTypes::TICKET_STATUS_REQUEST,
                contactType: ContactTypes::EMAIL,
                contact:     'bugaytimff@gmail.com',
                user:        Auth::user()?->getId(),
                ticketId:    Tickets::query()->first()?->getId(),
                employeeId:  Employees::query()->first()?->getId(),
            );
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());
        }
    }
}
