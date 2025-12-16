<?php

declare(strict_types=1);

namespace App\Filters;

use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceWageRatesFilter extends QueryFilters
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

    public function visit_type_id(?int $visitTypeId = null)
    {
        if (empty($visitTypeId)) {
            return $this->builder;
        }

        return $this->builder->where('attendance_wage_rates.visit_type_id', $visitTypeId);
    }

    public function amount(?float $amount = null)
    {
        if (empty($amount)) {
            return $this->builder;
        }

        return $this->builder->where('attendance_wage_rates.amount', $amount);
    }

    public function is_active(?int $isActive = null)
    {
        if ($isActive === null) {
            return $this->builder;
        }

        return $this->builder->where('attendance_wage_rates.is_active', $isActive);
    }
}

