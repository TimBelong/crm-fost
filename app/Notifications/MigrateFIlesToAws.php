<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Enums\OrderWorkStatuses;
use App\Models\Notifications;
use App\Repositories\OrdersRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class MigrateFIlesToAws extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected Notifications $notification,
        protected OrdersRepository $ordersRepository,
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
            ->subject(__('Nothing to migrate to aws'))
            ->greeting(__('Dear') . ', Admin')
            ->line(__('We would like to inform you that all files were migrated to AWS servers.'));
    }
}