<?php

declare(strict_types=1);

namespace App\Filters;

use Auth;
use Illuminate\Database\Eloquent\Builder;

class OrdersExportFilters extends OrdersFilters
{
    public function apply(Builder $builder): Builder
    {
        $builder = parent::apply($builder);

        $builder->selectRaw(
            '
            orders.id as order_id, 
            orders.created_at, 
            concat(client_branches.city, ", ", client_branches.address) as branch_name, 
            client_branches.number as branch_number,
            orders.run,
            order_number,
            until_date,
            hmg,
            realization,
            dph,
            note,
            invoice_number,
            fault_of_others,
            fault_of_branch,
            workers_quantity,
            working_hours,
            price_per_hour,
            price_total,
            warehouse,
            material,
            delivery,
            delivery_25,
            total'
        )
            ->leftJoin(
                'client_branches',
                'client_branches.id',
                '=',
                'orders.client_branch_id'
            )
            ->where('client_branches.company_id', '=', Auth::user()->activeCompany->getId());

        $builder->orderBy('orders.id', 'desc');

        $builder->leftJoin('clients', 'clients.id', '=', 'client_branches.client_id');
        $builder->whereNull('clients.deleted_at');
        $builder->where('orders.company_id', '=', Auth::user()->activeCompany->getId());

        if ($this->request->filled('has_file')) {
            $builder = $this->hasFile((int)$this->request->input('has_file'));
        }

        return $builder;
    }
}
