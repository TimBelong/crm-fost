<?php

namespace App\Filters\Api;

use App\Enums\OrderTypes;
use App\Filters\QueryFilters;
use Illuminate\Http\Request;

class OrderFilters extends QueryFilters
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function orderNumber(?string $orderNumber = null)
    {
        if (empty($orderNumber)) {
            return $this->builder;
        }

        return $this->builder->where('orders.order_number', 'like', '%' . $orderNumber . '%');
    }

    public function type(?string $type = null)
    {
        if (empty($type)) {
            return $this->builder;
        }

        return $this->builder->where('orders.type', $type);
    }
}