<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Notifications;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\HtmlString;

class ExtendTicketDueDateRequestNotification extends Notification implements ShouldQueue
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
            ->subject(__('Request for Deadline Extension', ['id' => $this->notification->getTicketId()]))
            ->greeting(__('Hello') . ', ' . $this->notification->employee->getFullName() . '!')
            ->line(
                __("Ticket :id - ':title'", [
                    'id' => $this->notification->ticket->getId(),
                    'title' => $this->notification->ticket->getTitle(),
                ])
            )
            ->line(__('A request for approval of a new deadline has been sent.'))
            ->line(
                __('Proposed new deadline is :date', [
                    'date' => Carbon::parse($this->notification->getContent())
                        ->tz(config('app.timezone_display'))
                        ->format('d.m.Y H:i'),
                ])
            )
            ->line(
                new HtmlString(
                    '<a href="' . route('tickets.approve-deadline', ['notification' => $this->notification])
                    . '" style="background-color: #4CAF50; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin-right: 10px;">'
                    . __('Approve Request') . '</a>' .
                    '<a href="' . route('tickets.decline-deadline', ['notification' => $this->notification])
                    . '" style="background-color: #f44336; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; display: inline-block; margin-left: 10px;">'
                    . __('Decline Request') . '</a>'
                )
            );
    }
}
