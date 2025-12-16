<?php

namespace App\Console\Commands;

use App\Enums\NotificationsStatuses;
use App\Factory\NotificationFactory;
use App\Models\Notifications;
use App\Repositories\NotificationsRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class NotifyTicketReminder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tickets:notify-ticket-reminder';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        Log::info('Starting ticket reminder notifications...');
        $notificationRepository = app(NotificationsRepository::class);
        $notifications = $notificationRepository->findReminwders();
        $factory = app(NotificationFactory::class);

        /** @var Notifications $notification */
        foreach ($notifications as $notification) {
            $notificationInstance = $factory->build($notification);
            $notification->notify($notificationInstance);
            $notification->setStatus(NotificationsStatuses::SENT);
            $notification->save();
        }
    }
}
