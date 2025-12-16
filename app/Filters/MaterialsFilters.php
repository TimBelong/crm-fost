<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class MaterialsFilters extends QueryFilters
{
    public function materialId(?string $materialId): Builder
    {
        if (!empty($materialId)) {
            return $this->builder->whereHas('materials', function (Builder $query) use ($materialId) {
                $query->where('materials.id', $materialId);
            });
        }

        return $this->builder;
    }

    public function name(?string $name): Builder
    {
        if (empty($name)) {
            return $this->builder;
        }

        return $this->builder->where('materials.name', 'like', '%' . $name . '%');
    }
}
