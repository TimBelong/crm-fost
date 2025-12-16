<?php

namespace App\Helpers\Html;

use App\Enums\TicketPriorities;

class TicketPrioritiesBadge
{
    public static function render(string $priority): string
    {
        $label = TicketPriorities::getLabel($priority);
        $badgeClass = match ($priority) {
            TicketPriorities::LOW => 'badge badge-light-success',
            TicketPriorities::MEDIUM => 'badge badge-light-warning',
            TicketPriorities::HIGH => 'badge badge-light-danger',
            TicketPriorities::URGENT => 'badge badge-dark',
            default => 'badge badge-light-secondary',
        };

        return '<span class="' . $badgeClass . '">' . $label . '</span>';
    }
}