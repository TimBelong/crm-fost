<?php

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

trait Filterable
{
    public static function filter(
        Builder $query,
        QueryFilters $filters
    ): Builder {
        return $filters->apply($query);
    }
}

