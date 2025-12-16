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
use Illuminate\Support\HtmlString;

class TicketMigrationSupervisorNotification extends Notification implements ShouldQueue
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
        $notificationData = json_decode($this->notification->getContent(), true);
        $ticketIds = $notificationData['ticket_ids'];
        $tickets = $this->ticketsRepository->findByIds($ticketIds);
        $fromEmployeeId = $notificationData['from_employee_id'];
        $toEmployeeId = $notificationData['to_employee_id'];
        $fromEmployee = $this->employeesRepository->find($fromEmployeeId);
        $toEmployee = $this->employeesRepository->find($toEmployeeId);

        return (new MailMessage())
            ->subject(__('Ticket Migration Notification'))
            ->greeting(__('Hello') . ', ' . $this->notification->supervisor->getFullName() . '!')
            ->line(
                new HtmlString(
                    __('The following tickets have been transferred from :fromEmployee to :toEmployee:', [
                        'fromEmployee' => '<strong>' . $fromEmployee->getFullName() . '</strong>',
                        'toEmployee' => '<strong>' . $toEmployee->getFullName() . '</strong>',
                    ]) . '<br>' .
                    $tickets->map(function ($ticket) {
                        return '<a href="' . route('tickets.show', ['ticketId' => $ticket->getId()]) . '">'
                            . $ticket->getTitle() . '</a>';
                    })->implode('<br>')
                )
            );
    }
}
