<?php

declare(strict_types=1);

namespace App\Observers;

use App\Enums\NotificationTypes;
use App\Events\NotificationCreatedEvent;
use App\Jobs\SendNotificationJob;
use App\Models\Notifications;

class NotificationObserver
{
    /**
     * Handle the Notifications "updated" event.
     */

    public function created(Notifications $notification): void
    {
        $this->process($notification);
    }

    public function updated(Notifications $notification): void
    {
        $this->process($notification);
    }

    protected function process(Notifications $notification): void
    {
        if ($notification->isReminder()) {
//            $delay = now()->diffInSeconds($notification->getRemindDate(), false);
//
//            if ($delay < 0 || $notification->ticket->isClosed()) {
//                return;
//            }
//
//            SendNotificationJob::dispatch($notification)->delay($delay);
            return;
        } elseif (in_array($notification->getType(), [NotificationTypes::WORK_STARTED, NotificationTypes::WORK_FINISHED]
        )) {
            NotificationCreatedEvent::dispatch($notification);
        } else {
            SendNotificationJob::dispatch($notification);
        }
    }
}
