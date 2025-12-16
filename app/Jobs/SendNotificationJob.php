<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Notifications;
use App\Services\NotificationsService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    protected NotificationsService $notificationService;

    public function __construct(
        protected Notifications $notification
    ) {
        $this->onQueue('notifications');
        $this->onConnection('redis');

        $this->notificationService = app(NotificationsService::class);
    }

    public function handle(): void
    {
        $this->notificationService->notify($this->notification);
    }
}
