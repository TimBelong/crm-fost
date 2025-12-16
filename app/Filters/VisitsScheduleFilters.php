<?php

declare(strict_types=1);

namespace App\Filters;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class VisitsScheduleFilters extends QueryFilters
{
    public function apply(Builder $builder): Builder
    {
        $builder->select(['visits_schedule.*',])->distinct()
            ->leftJoin('client_branches', 'visits_schedule.client_branch_id', '=', 'client_branches.id')
            ->leftJoin('order_has_visits', 'order_has_visits.visit_id', '=', 'visits_schedule.id')
            ->leftJoin('orders', 'orders.id', '=', 'order_has_visits.order_id');

        $builder->where('visits_schedule.employee_id', '=', \Auth::user()->employee->getId());

        return parent::apply($builder);
    }

    public function visitType(?string $type = null): Builder
    {
        if (empty($type)) {
            return $this->builder;
        }

        return $this->builder->where('visits_schedule.type', '=', $type);
    }

    public function date(?string $date = null): Builder
    {
        if (empty($date)) {
            return $this->builder;
        }

        $dateObj = Carbon::parse($date);

        $this->builder->where('visits_schedule.employee_id', '=', \Auth::user()->employee->getId());


        return $this->builder->whereDate('visits_schedule.date', '=', $dateObj->format('Y-m-d'));
    }

    public function clientBranchId(?int $id = null): Builder
    {
        if (empty($id)) {
            return $this->builder;
        }

        return $this->builder->where('visits_schedule.client_branch_id', '=', $id);
    }

    public function clientId(?int $id = null): Builder
    {
        if (empty($id)) {
            return $this->builder;
        }

        return $this->builder->where('client_branches.client_id', '=', $id);
    }

    public function orderBy(?string $orderBy = 'created_at'): Builder
    {
        $sort = $this->request->get('sort');

        if (!in_array($orderBy, ['priority', 'name']) || empty($orderBy)) {
            $orderBy = 'created_at';
        }

        return $this->builder->orderBy($orderBy, $sort ?? 'asc');
    }

    public function employeeId(?int $id = null): Builder
    {
        if (empty($id)) {
            return $this->builder;
        }

        return $this->builder->where('visits_schedule.employee_id', '=', $id);
    }
}
