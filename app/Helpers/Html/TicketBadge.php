<?php

namespace App\Helpers\Html;

use App\Models\Tickets;

class TicketBadge
{
    public static function renderTicketLink(Tickets $ticket): string
    {
        return '<a class="badge badge-light-default text-wrap text-start fs-6" href="' . route('tickets.show', $ticket) . '">
                    <span class="fa fa-link me-2 text-primary" style="cursor: pointer"></span>' . $ticket->getTitle() . '
                </a>';
    }
}