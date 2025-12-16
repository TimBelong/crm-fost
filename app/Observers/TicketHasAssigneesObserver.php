<?php

declare(strict_types=1);

namespace App\Observers;

use App\Services\TicketsService;

class TicketHasAssigneesObserver
{
    public function __construct(protected TicketsService $ticketService)
    {
    }
}
