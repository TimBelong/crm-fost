<?php

namespace App\Helpers\Html;

use App\Enums\TicketStatuses;

class TicketStatusesBadge
{
    public static function render(string $status): string
    {
        return match ($status) {
            TicketStatuses::OPEN => 'bg-light-primary text-primary',
            TicketStatuses::IN_PROGRESS => 'bg-light-warning text-warning',
            TicketStatuses::RESOLVED => 'bg-light-success text-success',
            TicketStatuses::CLOSED => 'bg-light-secondary text-dark',
            TicketStatuses::REOPENED => 'bg-light-info text-info',
            default => 'bg-light text-dark',
        };
    }
}