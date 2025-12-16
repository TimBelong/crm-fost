<?php

declare(strict_types=1);

namespace App\Helpers\Html;

use App\Enums\VisitTypes;

class VisitTypeBadge
{
    public static function render(?string $type): string
    {
        $map = [
            VisitTypes::REGULAR => ['bg-light-primary', 'text-primary'],
            VisitTypes::CUMULATIVE => ['bg-light-warning', 'text-warning'],
            VisitTypes::ACCIDENT => ['bg-light-danger', 'text-danger'],
            VisitTypes::CLEANING_FREEZERS => ['bg-light-success', 'text-success'],
            VisitTypes::MOP_CLEANING => ['bg-light-secondary', 'text-secondary'],
            VisitTypes::MOVED => ['bg-light-primary', 'text-primary'],
        ];

        [$bg, $text] = $map[$type] ?? ['bg-light', 'text-muted'];
        return "<span class=\"badge {$bg} {$text} fs-6\">" . __(VisitTypes::getLabel($type)) . "</span>";
    }
} 