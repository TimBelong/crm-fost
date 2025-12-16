<?php

declare(strict_types=1);

namespace App\Helpers\Html;

use App\Enums\TicketTypes;

class TicketTypesBadge
{
    public static function render(?string $type = null): string
    {
        return match ($type) {
            TicketTypes::SINGLE => '<span class="badge badge-light-primary">' . TicketTypes::getLabel($type) . '</span>',
            TicketTypes::RECURRING => '<span class="badge badge-light-info">' . TicketTypes::getLabel($type) . '</span>',
            default => '<span class="badge badge-light-secondary">' . __('Unknown') . '</span>',
        };
    }
}