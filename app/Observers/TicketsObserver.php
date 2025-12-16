<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Tickets;
use App\Repositories\TicketsRepository;

class TicketsObserver
{
    public function __construct(
        protected TicketsRepository $ticketsRepository,
    ) {
    }

    public function updated(Tickets $ticket): void
    {

    }
}
