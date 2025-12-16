<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class VisitTypesFilters extends QueryFilters
{
    public function number(?string $number = null): Builder
    {
        if (empty($number)) {
            return $this->builder;
        }

        return $this->builder->where('visit_types.number', 'like', '%' . $number . '%');
    }

    public function title(?string $title = null): Builder
    {
        if (empty($title)) {
            return $this->builder;
        }

        return $this->builder->where('visit_types.title', 'like', '%' . $title . '%');
    }

    public function type(?string $type = null): Builder
    {
        if (empty($type)) {
            return $this->builder;
        }

        return $this->builder->where('visit_types.type', 'like', '%' . $type . '%');
    }
}

