<?php

namespace App\Helpers;

class BoolBadge
{
    public static function render(bool $value): string
    {
        return $value ? '<span class="badge badge-success">' . __('Yes') . '</span>'
            : '<span class="badge badge-danger">' . __('No') . '</span>';
    }

    public static function reverse(bool $value): string
    {
        return $value ? '<span class="badge badge-danger">' . __('Yes') . '</span>'
            : '<span class="badge badge-success">' . __('No') . '</span>';
    }
}