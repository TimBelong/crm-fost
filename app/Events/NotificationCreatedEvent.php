<?php

namespace App\Events;

use App\Jobs\SendNotificationJob;
use App\Models\Notifications;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationCreatedEvent implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public Notifications $notification;
    protected bool $pushEnabled = true;

    /**
     * Create a new event instance.
     */
    public function __construct(Notifications $notification)
    {
        $this->notification = $notification;
    }

    public function handle(): void
    {
        SendNotificationJob::dispatch($this->notification);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return ['notifications'];
    }

    public function broadcastAs()
    {
        return 'notification.sent';
    }

    public function broadcastWith()
    {
        $this->pushEnabled = false;

        return [
            'pushEnabled' => $this->pushEnabled,
            'notification' => $this->notification,
            'branch' => $this->notification->visit?->clientBranch?->getLabel(),
            'visitUrl' => route('visits-schedule.show', $this->notification->visit?->getId()),
        ];
    }
}
