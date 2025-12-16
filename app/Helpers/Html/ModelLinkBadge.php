<?php

namespace App\Helpers\Html;

use App\Models\CarControls;

class ModelLinkBadge
{
    public static function renderLink(?string $label = null, ?string $link = null): string
    {
        if ($label) {
            return '<a class="badge badge-light-primary" href="' . $link . '">
                        <i class="fa fa-link" style="cursor: pointer"></i>&nbsp;' . $label . '
                    </a>';
        }

        return '<span class="badge badge-light-secondary">' . __('No control') . '</span>';
    }
}