<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Database\Eloquent\Builder;

class ClientBranchesFilters extends QueryFilters
{
    public function name(?string $name = null): Builder
    {
        if (empty($name)) {
            return $this->builder;
        }

        return $this->builder->where('client_branches.id', 'like', '%' . $name . '%');
    }

    public function orderBy(): Builder
    {
        return $this->builder->orderBy('client_branches.' . $this->orderBy, $this->sort ?? 'asc');
    }

    public function clientBranchId(?int $id = null): Builder
    {
        if (empty($id)) {
            return $this->builder;
        }

        return $this->builder->where('client_branches.id', $id);
    }

    public function clientBranchNumber(?string $number = null): Builder
    {
        if (empty($number)) {
            return $this->builder;
        }

        return $this->builder->where('client_branches.number', 'like', '%' . $number . '%');
    }

    public function clientBranchRun(?string $run = null): Builder
    {
        if (empty($run)) {
            return $this->builder;
        }

        return $this->builder->where('client_branches.run', 'like', '%' . $run . '%');
    }

    public function clientBranchAddress(?string $address = null): Builder
    {
        if (empty($address)) {
            return $this->builder;
        }

        return $this->builder->where(function ($query) use ($address) {
            $query->where('client_branches.address', 'like', '%' . $address . '%')
                ->orWhere('client_branches.city', 'like', '%' . $address . '%');
        });
    }
}
