<?php

declare(strict_types=1);

namespace App\Filters\Api;

use App\Filters\QueryFilters;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShiftFilters extends QueryFilters
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function apply(Builder $builder): Builder
    {
        $builder = parent::apply($builder);

        if ($this->request->has('employee_id') === false) {
            $builder->where('shifts.supervisor_id', '=', Auth::user()->employee?->getId());
        }

        if ($this->request->has('date')) {

            $carbonDate = Carbon::parse($this->request->input('date'));
            $builder->where('shifts.date', '=', $carbonDate->startOfDay()->format('Y-m-d 00:00:00'));
        }

        return $builder;
    }

    public function date(?string $date = null)
    {
        if (empty($date)) {
            return $this->builder;
        }

        return $this->builder;
    }
}