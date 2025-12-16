<?php

declare(strict_types=1);

namespace App\Helpers\Html;

use App\Repositories\EmployeesRepository;

class EmployeesWithoutResidencePermitBadge
{
    public static function render(string $type = 'company'): string
    {
        /** @var EmployeesRepository $repository */
        $repository = app(EmployeesRepository::class);

        $count = match($type) {
            'company' => $repository->countCompanyEmployeesWithoutResidencePermit(),
            'supplier' => $repository->countSuppliersWithoutResidencePermit(),
            default => 0,
        };

        if ($count > 0) {
            return '<span class="badge badge-danger ms-2">' . $count . '</span>';
        }

        return '';
    }
}