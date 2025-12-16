<?php

declare(strict_types=1);

namespace App\Filters;

use App\Enums\OrderWorkStatuses;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class OrdersFilters extends QueryFilters
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function clientBranchId(mixed $clientBranchId = null)
    {
        if (empty($clientBranchId)) {
            return $this->builder;
        }

        if (is_array($clientBranchId)) {
            return $this->builder->whereIn('orders.client_branch_id', $clientBranchId);
        }

        return $this->builder->where('orders.client_branch_id', $clientBranchId);
    }

    public function orderNumber(?string $orderNumber = null)
    {
        if (empty($orderNumber)) {
            return $this->builder;
        }

        return $this->builder->where('orders.order_number', 'like', '%' . $orderNumber . '%');
    }

    public function branchNumber(?string $branchNumber = null)
    {
        if (empty($branchNumber)) {
            return $this->builder;
        }

        return $this->builder->where('client_branches.number', 'like', '%' . $branchNumber . '%');
    }

    public function createdAtDateRange(?string $dateRange = null)
    {
        if (empty($dateRange)) {
            return $this->builder;
        }

        [$dateFrom, $dateTo] = $this->splitRange($dateRange);

        return $this->builder->where(function (Builder $query) use ($dateFrom, $dateTo) {
            $query->whereBetween('orders.created_at', [$dateFrom, $dateTo]);
        });
    }

    public function realizationDateRange(?string $dateRange = null)
    {
        if (empty($dateRange)) {
            return $this->builder;
        }

        [$dateFrom, $dateTo] = $this->splitRange($dateRange);

        return $this->builder->where(function (Builder $query) use ($dateFrom, $dateTo) {
            $query->whereBetween('orders.realization', [$dateFrom, $dateTo]);
        });
    }

    public function delayedFault(?string $delayedFault = 'delayed_fault'): Builder
    {
        if (empty($delayedFault)) {
            return $this->builder;
        }

        return $this->builder->where('orders.delayed_fault', 'like', '%' . $delayedFault . '%');
    }

    public function run(?string $run = null): Builder
    {
        if (empty($run)) {
            return $this->builder;
        }

        return $this->builder->where('orders.run', $run);
    }

    public function hasFile(?int $hasFile = null)
    {
        if (is_null($hasFile)) {
            return $this->builder;
        }

        if ($hasFile === 1) {
            return $this->builder->whereHas('file');
        } else {
            return $this->builder->whereDoesntHave('file');
        }
    }

    public function orderType(?string $orderType = null): Builder
    {
        if (empty($orderType)) {
            return $this->builder;
        }

        return $this->builder->where('orders.type', $orderType);
    }

    public function status(?string $status = null): Builder
    {
        if (empty($status)) {
            return $this->builder;
        }

        return $this->builder->where('orders.status', $status);
    }

    public function workStatus(?string $workStatus = null): Builder
    {
        if (empty($workStatus)) {
            return $this->builder;
        }

        if ($workStatus === 'not_done') {
            return $this->builder
                ->where('orders.work_status', '!=', OrderWorkStatuses::DONE)
                ->whereNotNull('orders.until_date')
                ->whereRaw('NOW() > orders.until_date');
        }

        return $this->builder->where('orders.work_status', $workStatus);
    }
}
