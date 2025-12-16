<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Notifications;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketDeadlineDecline extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Notifications $notification,
        protected EmployeesRepository $employeesRepository,
        protected TicketsRepository $ticketsRepository,
    ) {
        $this->onConnection('redis');
        $this->onQueue('notifications');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(): array
    {
        $via[] = 'mail';

        return $via;
    }

    public function toMail(): MailMessage
    {
        return (new MailMessage())
            ->subject(
                __('Ticket :id: Deadline Extension Request Declined', ['id' => $this->notification->getTicketId()])
            )
            ->greeting(__('Hello') . ', ' . $this->notification->employee->getFullName() . '!')
            ->line(
                __("Ticket :id - ':title'", [
                    'id' => $this->notification->ticket->getId(),
                    'title' => $this->notification->ticket->getTitle(),
                ])
            )
            ->line(
                __(
                    'The request for a deadline extension has been declined. Current deadline remains at :date.',
                    [
                        'id' => $this->notification->getTicketId(),
                        'title' => $this->notification->ticket->getTitle(),
                        'date' => $this->notification->ticket->getDueDate()->tz(config('app.timezone_display'))->format(
                            'd.m.Y H:i'
                        ),
                    ]
                )
            );
    }
}
