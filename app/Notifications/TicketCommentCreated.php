<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Comments;
use App\Models\Notifications;
use App\Repositories\CommentsRepository;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TicketCommentCreated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Notifications $notification,
        protected EmployeesRepository $employeesRepository,
        protected TicketsRepository $ticketsRepository,
        protected CommentsRepository $commentsRepository,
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
        $comment = $this->commentsRepository->find($this->notification->getCommentId());
        $message = (new MailMessage())
            ->subject(__('New comment added to ticket :id', ['id' => $this->notification->getTicketId()]))
            ->greeting(__('Hello') . ', ' . $this->notification->employee->getFullName() . '!')
            ->line(
                __("Ticket :id - ':title'", [
                    'id' => $this->notification->ticket->getId(),
                    'title' => $this->notification->ticket->getTitle(),
                ])
            )
            ->line(__('A new comment has been added to the ticket.'))
            ->line(__('Click below to view details') . ':');

        if ($comment instanceof Comments) {
            $message->line(__('Comment: :comment', ['comment' => $comment->getContent()]));
            $author = $comment->user->employee?->getFullName() ?? $comment->user?->getEmail();
            $message->line(__('Author: :employee', ['employee' => $author]));
        }

        $message->action(__('Ticket'), route('tickets.edit', $this->notification->getTicketId()));

        return $message;
    }
}
