<?php

declare(strict_types=1);

namespace App\Filters;

use Carbon\Carbon;
use Illuminate\Http\Request;

class CarsFilters extends QueryFilters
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


    public function carBrand(?string $brand = null)
    {
        if (empty($brand)) {
            return $this->builder;
        }

        return $this->builder->where('cars.brand', 'like', '%' . $brand . '%');
    }

    public function carNumber(?string $number = null)
    {
        if (empty($number)) {
            return $this->builder;
        }

        return $this->builder->where('cars.number', 'like', '%' . $number . '%');
    }

    public function carStatus(?string $status = null)
    {
        if (empty($status)) {
            return $this->builder;
        }

        return $this->builder->where('cars.status', $status);
    }
}
