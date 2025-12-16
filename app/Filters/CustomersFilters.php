<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class CustomersFilters extends QueryFilters
{
    public function apply(Builder $builder): Builder
    {
        return parent::apply($builder);
    }
}
