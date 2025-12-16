<?php

declare(strict_types=1);

namespace App\Filters;

use Carbon\Carbon;
use Illuminate\Http\Request;

class TransportationFilters extends QueryFilters
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
        if (empty($request->get('created_at_date_range'))) {
            $dateTo = Carbon::now();
            $dateFrom = Carbon::now()->modify('-1 month');

            $request->merge(
                [
                    'created_at_date_range' => $dateFrom->format('Y-m-d H:i:s') . ' - ' . $dateTo->format(
                            'Y-m-d H:i:s'
                        ),
                ]
            );
        }
    }

    public function name(?string $name = null)
    {
        if (empty($name)) {
            return $this->builder;
        }

        return $this->builder->where('transportation.name', $name);
    }

    public function amount(?float $amount = null)
    {
        if (empty($amount)) {
            return $this->builder;
        }

        return $this->builder->where('transportation.amount', $amount);
    }
}