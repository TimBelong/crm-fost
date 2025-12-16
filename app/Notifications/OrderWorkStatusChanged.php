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
use Illuminate\Support\HtmlString;

class OrderWorkStatusChanged extends Notification implements ShouldQueue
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
        $order = $this->ordersRepository->find($this->notification->getOrderId());
        $workStatus = OrderWorkStatuses::getLabel($order->getWorkStatus());

        return (new MailMessage())
            ->subject(__('Order Status Update - Order #:number', ['number' => $order->getOrderNumber()]))
            ->greeting(__('Dear') . ' ' . $order->branch->client->getName() . ',')
            ->line(__('We would like to inform you that your order status has been updated.'))
            ->line(__('Order Details:'))
            ->line(__('Order Number: :number', ['number' => $order->getOrderNumber()]))
            ->line(__('Branch: :branch', ['branch' => $order->branch->getLabel()]))
            ->line(__('Current Status: :status', ['status' => $workStatus]));
    }
}