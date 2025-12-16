<?php

namespace App\DataObjects;

class TicketsStatsDto
{
    public function __construct(
        public ?int $totalTickets = null,
        public ?int $openTickets = null,
        public ?int $inProgressTickets = null,
        public ?int $resolvedTickets = null,
        public ?int $closedTickets = null,
        public ?int $expiredTickets = null
    ) {
    }

    public function getTotal(): ?int
    {
        return $this->totalTickets;
    }

    public function getOpenTickets(): ?int
    {
        return $this->openTickets;
    }

    public function getInProgressTickets(): ?int
    {
        return $this->inProgressTickets;
    }

    public function getResolvedTickets(): ?int
    {
        return $this->resolvedTickets;
    }

    public function getExpiredTickets(): ?int
    {
        return $this->expiredTickets;
    }

    /**
     * @return int|null
     */
    public function getTotalTickets(): ?int
    {
        return $this->totalTickets;
    }

    public function getClosedTickets(): ?int
    {
        return $this->closedTickets;
    }
}