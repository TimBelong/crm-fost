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

class TicketDueDateChangedNotification extends Notification implements ShouldQueue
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
            ->subject(__('Ticket due date changed'))
            ->greeting(__('Hello') . ', ' . $this->notification->employee->getFullName() . '!')
            ->line(
                __("Ticket :id - ':title'", [
                    'id' => $this->notification->ticket->getId(),
                    'title' => $this->notification->ticket->getTitle(),
                ])
            )
            ->line(__('The due date of the ticket has been changed'))
            ->line(
                __('New due date: :date', [
                    'date' => $this->notification->ticket->getDueDate()
                        ?->tz(config('app.timezone_display'))
                        ->format('d.m.Y H:i'),
                ])
            )
            ->action(__('Ticket'), route('tickets.edit', $this->notification->getTicketId()));
    }
}
