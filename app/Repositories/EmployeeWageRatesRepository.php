<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\EmployeeWageRates;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EmployeeWageRatesRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return EmployeeWageRates::all();
    }

    public function find($id): Model|array|null
    {
        return EmployeeWageRates::find($id);
    }

    public function create($attributes): Model|EmployeeWageRates
    {
        return EmployeeWageRates::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return EmployeeWageRates::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return EmployeeWageRates::find($id)->delete();
    }

    public function search(string $term, int $page): array
    {
        $query = EmployeeWageRates::query()
            ->with(['visitType', 'employee'])
            ->select(
                [
                    'employee_wage_rates.id',
                    DB::raw("CONCAT(employees.first_name, ' ', employees.last_name, ' | ', visit_types.title, ' | ', employee_wage_rates.amount, ' CZK/h') AS text"),
                ]
            )
            ->join('visit_types', 'visit_types.id', '=', 'employee_wage_rates.visit_type_id')
            ->join('employees', 'employees.id', '=', 'employee_wage_rates.employee_id')
            ->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('employees.first_name', 'like', '%' . $term . '%')
                        ->orWhere('employees.last_name', 'like', '%' . $term . '%')
                        ->orWhere('visit_types.title', 'like', '%' . $term . '%')
                        ->orWhere('employee_wage_rates.amount', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }

    /**
     * Find employee wage rate by employee and visit type
     */
    public function findByEmployeeAndVisitType(int $employeeId, int $visitTypeId): Model|EmployeeWageRates|null
    {
        return EmployeeWageRates::where('employee_id', $employeeId)
            ->where('visit_type_id', $visitTypeId)
            ->first();
    }

    /**
     * Get all employee wage rates for a specific visit type
     */
    public function getByVisitType(int $visitTypeId): Collection
    {
        return EmployeeWageRates::where('visit_type_id', $visitTypeId)->get();
    }

    /**
     * Get all employee wage rates for a specific employee
     */
    public function getByEmployee(int $employeeId): Collection
    {
        return EmployeeWageRates::where('employee_id', $employeeId)->get();
    }

    /**
     * Bulk create employee wage rates
     */
    public function bulkCreate(array $records): bool
    {
        return EmployeeWageRates::insert($records);
    }

    public function updateAmountForVisitType(int $visitTypeId, float $amount): void
    {
        EmployeeWageRates::where('visit_type_id', $visitTypeId)
            ->update(['amount' => $amount, 'updated_at' => now()]);
    }
}

