<?php

declare(strict_types=1);

namespace App\Filters;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class OrdersCrmFilters extends OrdersFilters
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function apply(Builder $builder): Builder
    {
        $builder = parent::apply($builder);

        $builder->select(
            [
                'orders.*',
                'clients.id as client_id',
                'client_branches.number',
            ]
        );

        $builder->leftJoin('client_branches', 'client_branches.id', '=', 'orders.client_branch_id');
        $builder->leftJoin('clients', 'clients.id', '=', 'client_branches.client_id');
        $builder->whereNull('clients.deleted_at');
        $builder->where('orders.company_id', '=', Auth::user()->activeCompany->getId());

        if ($this->request->filled('has_file')) {
            $builder = $this->hasFile((int)$this->request->input('has_file'));
        }

        return $this->filterByRoles($builder);
    }


    private function filterByRoles(Builder $builder): Builder
    {
        if (Auth::user()->hasAnyRole(['administrator', 'superadmin'])) {
            return $builder;
        }

        if (Auth::user()->hasRole('client')) {
            return $builder->where('client_branches.client_id', Auth::user()->getClientId());
        }

        return $builder->where('orders.id', '=', 0); // Return empty result
    }
}
