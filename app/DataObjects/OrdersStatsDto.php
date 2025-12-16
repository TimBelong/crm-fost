<?php

namespace App\DataObjects;

class OrdersStatsDto
{
    public function __construct(
        public ?int $totalOrders = null,
        public ?int $cumulativeOrders = null,
        public ?int $regularOrders = null,
        public ?int $cumulativeOrdersDone = null,
        public ?int $regularOrdersDone  = null,
        public ?int $ordersWithoutDoneStatus = null,
        public ?int $ordersWithoutClientNotificationEmail = null,
        public ?int $ordersWorkNotDone = null
    ) {
    }

    public function getTotal(): ?int
    {
        return $this->totalOrders;
    }

    public function getCumulative(): ?int
    {
        return $this->cumulativeOrders;
    }

    public function getRegular(): ?int
    {
        return $this->regularOrders;
    }

    public function getCumulativeDone(): ?int
    {
        return $this->cumulativeOrdersDone;
    }

    public function getRegularDone(): ?int
    {
        return $this->regularOrdersDone;
    }

    public function getOpen(): ?int
    {
        return $this->ordersWithoutDoneStatus;
    }

    public function getOrdersWithoutClientNotificationEmail(): ?int
    {
        return $this->ordersWithoutClientNotificationEmail;
    }

    public function getWorkNotDone(): ?int
    {
        return $this->ordersWorkNotDone;
    }
}