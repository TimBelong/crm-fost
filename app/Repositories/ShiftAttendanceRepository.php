<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\ShiftAttendance;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Log;

class ShiftAttendanceRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return ShiftAttendance::all();
    }

    public function find($id): Model|Collection|ShiftAttendance|array|null
    {
        return ShiftAttendance::find($id);
    }

    public function findByShiftId(int $shiftId): Collection
    {
        return ShiftAttendance::where('shift_id', $shiftId)->get();
    }

    public function create($attributes): Model|ShiftAttendance
    {
        return ShiftAttendance::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return ShiftAttendance::find($id)?->update($attributes);
    }

    public function delete($id): ?bool
    {
        return ShiftAttendance::find($id)?->delete();
    }

    public function getItemsByShiftId(int $shiftId): Collection
    {
        return ShiftAttendance::where('shift_id', $shiftId)->get();
    }

    public function findByShiftAndEmployee(int $shiftId, int $employeeId): ?ShiftAttendance
    {
        return ShiftAttendance::where('shift_id', $shiftId)
            ->where('employee_id', $employeeId)
            ->first();
    }

    public function findByEmployeeId(int $employeeId): Model|ShiftAttendance|null
    {
        return ShiftAttendance::where('employee_id', $employeeId)->first();
    }

    public function getShiftIdsByEmployeeIds(array $employeeIds): array
    {
        return ShiftAttendance::query()
            ->whereIn('employee_id', $employeeIds)
            ->pluck('shift_id')
            ->unique()
            ->toArray();
    }

    public function isEmployeeBusyOnDate(int $employeeId, string $date): bool
    {
        return ShiftAttendance::whereHas('shift', function($query) use ($date) {
            $query->where('date', $date);
        })
            ->where('employee_id', $employeeId)
            ->exists();
    }

    public function replicateToShift(ShiftAttendance $attendance, int $shiftId): ShiftAttendance
    {
        $newAttendance = $attendance->replicate();
        $newAttendance->shift_id = $shiftId;
        $newAttendance->save();

        return $newAttendance;
    }
}