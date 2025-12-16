<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\AttendanceWageRates;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class AttendanceWageRatesRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return AttendanceWageRates::all();
    }

    public function find($id): Model|array|null
    {
        return AttendanceWageRates::find($id);
    }

    public function create($attributes): Model|AttendanceWageRates
    {
        return AttendanceWageRates::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return AttendanceWageRates::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return AttendanceWageRates::find($id)->delete();
    }

    public function search(string $term, int $page): array
    {
        $query = AttendanceWageRates::query()
            ->with('visitType')
            ->select(
                [
                    'attendance_wage_rates.id',
                    DB::raw("CONCAT(visit_types.title, ' (', visit_types.number, ') | ', attendance_wage_rates.amount, ' CZK/h') AS text"),
                ]
            )
            ->join('visit_types', 'visit_types.id', '=', 'attendance_wage_rates.visit_type_id')
            ->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('visit_types.title', 'like', '%' . $term . '%')
                        ->orWhere('visit_types.number', 'like', '%' . $term . '%')
                        ->orWhere('attendance_wage_rates.amount', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }

    public function findByVisitType($visitType): Model|array|null
    {
        return AttendanceWageRates::where('type', $visitType)->first();
    }

    public function deactivateActiveRatesByVisitType(int $visitTypeId): int
    {
        $result = AttendanceWageRates::where('visit_type_id', $visitTypeId)
            ->where('is_active', 1)
            ->update(['is_active' => 0]);

        return is_bool($result) ? 0 : $result;
    }

    public function findActiveRateByVisitType(int $visitTypeId, ?int $excludeId = null): Model|AttendanceWageRates|null
    {
        $query = AttendanceWageRates::where('visit_type_id', $visitTypeId)
            ->where('is_active', 1);

        if ($excludeId !== null) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->first();
    }

    public function existsByVisitType(int $visitTypeId): bool
    {
        return AttendanceWageRates::where('visit_type_id', $visitTypeId)->exists();
    }
    public function getActiveWithVisitTypes(): Collection
    {
        return AttendanceWageRates::with('visitType')
            ->where('is_active', 1)
            ->get();
    }
}

