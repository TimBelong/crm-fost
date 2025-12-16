<?php

declare(strict_types=1);

namespace App\Helpers\Html;

use App\Repositories\ClientBranchesRepository;

class BranchesWithoutCoordinatesBadge
{
    public static function render(): string
    {
        /** @var ClientBranchesRepository $repository */
        $repository = app(ClientBranchesRepository::class);

        if ($repository->countBranchesWithoutCoordinates() > 0) {
            return '<span class="badge badge-danger ms-2">' . $repository->countBranchesWithoutCoordinates() . '</span>';
        }

        return '';
    }
}