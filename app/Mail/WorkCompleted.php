<?php

declare(strict_types=1);

namespace App\Mail;

use App\Models\Notifications;
use App\Models\User;
use App\Models\VisitsSchedule;
use App\Repositories\UsersRepository;
use App\Repositories\VisitsScheduleRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class WorkCompleted extends Mailable
{
    use Queueable;
    use SerializesModels;

    protected VisitsSchedule $visit;
    protected User $user;
    protected VisitsScheduleRepository $visitsScheduleRepository;
    protected UsersRepository $userRepository;

    /**
     * Create a new message instance.
     */
    public function __construct(
        protected Notifications $notification
    ) {
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
        $this->userRepository = app(UsersRepository::class);

        $this->visit = $this->visitsScheduleRepository->find($this->notification->visit_id);
        $this->user = $this->userRepository->find($this->notification->user);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from:    new Address(
                         address: env('MAIL_FROM_ADDRESS'),
                         name:    env('MAIL_FROM_NAME')
                     ),
            subject: __('End of work'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.work-completed',
            with: [
                      'notification' => $this->notification,
                      'visit' => $this->visit,
                      'user' => $this->user,
                  ],
        );
    }
}
