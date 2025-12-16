<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Mail\WorkStarted;
use App\Models\Clients;
use App\Models\Notifications;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class WorkStartedNotification extends Notification
{
    use Queueable;

    public function __construct(protected Notifications $notification)
    {
        $this->onConnection('redis');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(): array
    {
        $client = $this->notification->client;
        $via = [];
        if ($client instanceof Clients) {

            if ($client->settings?->pushEnabled()) {
                $via[] = 'broadcast';
            }

            if ($client->settings?->emailEnabled()) {
                $via[] = 'mail';
            }
        }

        return $via;
    }

    public function toMail(): Mailable
    {
        return (new WorkStarted($this->notification))
            ->to($this->notification->getContact());
    }

    public function toBroadcast(): BroadcastMessage
    {
        return (new BroadcastMessage(
            [
                'notification' => $this->notification,
                'branch' => $this->notification->visit?->clientBranch?->getLabel(),
                'visitUrl' => route('visits-schedule.show', $this->notification->visit?->getId()),
            ]
        ));
    }

    public function toArray()
    {
        return [
            'notification' => $this->notification,
            'branch' => $this->notification->visit?->clientBranch?->getLabel(),
            'visitUrl' => route('visits-schedule.show', $this->notification->visit?->getId()),
        ];
    }
}
