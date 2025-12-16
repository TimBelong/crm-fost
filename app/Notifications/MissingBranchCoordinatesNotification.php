<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Notifications;
use App\Repositories\ClientsRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Log;

class MissingBranchCoordinatesNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @var array
     */
    protected $contentData;

    public function __construct(
        protected Notifications $notification,
        protected ClientsRepository $clientsRepository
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
        $client = $this->notification->getClientId() ? $this->clientsRepository->find(
            $this->notification->getClientId()
        ) : null;

        $mailMessage = (new MailMessage())
            ->subject(__('Branches without coordinates: :count', ['count' => $this->notification->getContent()]))
            ->greeting(__('Hello') . '!');

        if ($client) {
            $mailMessage->line(__('For client :clientName :count branches were identified without coordinates.', [
                'clientName' => $client->getName(),
                'count' => $this->notification->getContent(),
            ]));
        } else {
            $mailMessage->line(
                __(
                    ':count branches were identified without coordinates.',
                    ['count' => $this->notification->getContent()]
                )
            );
        }

        return $mailMessage->action(__('View Branches'), route('branches.without-coordinates', ['client' => $client]));

    }
}