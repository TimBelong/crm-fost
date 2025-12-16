<?php

namespace App\Helpers\Html;

class RecurringTicketBadge
{
    public static function renderNextTicket(?int $ticketId): string
    {
        if ($ticketId) {
            return '<a class="badge badge-light-primary" href="' . route('tickets.show', ['ticket' => $ticketId]) . '">
                        <i class="fa fa-link" style="cursor: pointer"></i>&nbsp;' . __('Next Ticket') . '
                    </a>';
        }

        return '<span class="badge badge-light-secondary">' . __('No Next Ticket') . '</span>';
    }
}