<?php

declare(strict_types=1);

namespace App\Filters\Api;

use App\Filters\QueryFilters;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class MaterialFilters extends QueryFilters
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function apply(Builder $builder): Builder
    {
        $builder = parent::apply($builder);

        // Always sort by priority first (priority=1 first, then others), then by name
        return $builder->orderByRaw('CASE WHEN priority = 1 THEN 0 ELSE 1 END')
            ->orderBy('name', 'asc');
    }

    public function name(?string $name = null)
    {
        if (empty($name)) {
            return $this->builder;
        }

        return $this->builder->where('name', 'like', '%' . $name . '%');
    }
}