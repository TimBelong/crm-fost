<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class InvoicesFilters extends QueryFilters
{
    public function materialId(?string $invoiceId): Builder
    {
        if (!empty($invoiceId)) {
            return $this->builder->whereHas('invoices', function (Builder $query) use ($invoiceId) {
                $query->where('invoices.id', $invoiceId);
            });
        }

        return $this->builder;
    }
}
