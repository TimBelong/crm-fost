<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ServicesFilters extends QueryFilters
{
    public function name(?string $name = null): Builder
    {
        if (empty($name)) {
            return $this->builder;
        }

        return $this->builder->where('services.name', 'like', '%' . $name . '%');
    }

}
