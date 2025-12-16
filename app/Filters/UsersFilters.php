<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class UsersFilters extends QueryFilters
{
    public function apply(Builder $builder): Builder
    {
        return parent::apply($builder);
    }

    public function email(?string $email = null): Builder
    {
        if (empty($email)) {
            return $this->builder;
        }

        return $this->builder->where('email', 'like', '%' . $email . '%');
    }

    public function name(?string $name = null): Builder
    {
        if (empty($name)) {
            return $this->builder;
        }

        return $this->builder->where('name', 'like', '%' . $name . '%');
    }
}
