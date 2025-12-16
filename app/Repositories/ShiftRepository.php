<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\OrderWorkStatuses;
use App\Enums\VisitTypes;
use App\Filters\Api\ShiftFilters;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\VisitsSchedule;

class ShiftRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return Shift::all();
    }

    public function find($id): Model|Collection|Shift|array|null
    {
        return Shift::query()->with(['shiftAttendance'])->find($id);
    }

    public function create($attributes): Model|Shift
    {
        return Shift::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Shift::find($id)?->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Shift::find($id)?->delete();
    }

    public function getItemsByShiftId(int $shiftId): Collection
    {
        return Shift::where('shift_id', $shiftId)->get();
    }

    public function deleteItems(array $ids): void
    {
        Shift::whereIn('id', $ids)->delete();
    }

    public function filteredAll(ShiftFilters $filters): LengthAwarePaginator
    {
        $query = Shift::filter(
            Shift::query()->with(
                [
                    'shiftAttendance',
                    'attachments',
                    'shiftRoutes',
                ]
            )->select(['shifts.*']),
            $filters
        );

        return $query->paginate(perPage: $filters->pageSize, page: $filters->page);
    }

    public function getShiftByEmployeeId(int $employeeId, Carbon $date): Shift|Model|null
    {
        $dateStart = clone $date;
        $dateEnd = clone $date;

        return Shift::query()
            ->with(['shiftAttendance'])
            ->where('supervisor_id', $employeeId)
            ->whereBetween('date', [
                $dateStart->startOfDay(),
                $dateEnd->endOfDay(),
            ])
            ->first();
    }

    /**
     * Find shifts by date
     *
     * @param string $date Date in Y-m-d format
     *
     * @return Collection|Shift[] Shifts on the given date
     */
    public function findByDate(Carbon $date): Collection|array
    {
        return Shift::query()
            ->with(['shiftAttendance'])
            ->whereBetween('date', [
                $date->startOfDay()->format('Y-m-d H:i:s'),
                $date->endOfDay()->format('Y-m-d H:i:s'),
            ])
            ->get();
    }

    public function employeeHasShiftOnDate(int $employeeId, Carbon $date): bool
    {
        return Shift::where('date', $date->format('Y-m-d'))
            ->where(function ($query) use ($employeeId) {
                $query->where('supervisor_id', $employeeId)
                    ->orWhereHas('shiftAttendance', function ($q) use ($employeeId) {
                        $q->where('employee_id', $employeeId);
                    });
            })
            ->exists();
    }

    public function findBySupervisorAndDate(int $supervisorId, string $date): ?Shift
    {
        return Shift::where('supervisor_id', $supervisorId)
            ->whereDate('date', $date)
            ->first();
    }

    public function findActiveNonScheduleVisits(int $shiftId)
    {
        $shift = $this->find($shiftId);

        return $shift->visits()
            ->whereHas('orders', function ($query) {
                $query->where('work_status', '!=', OrderWorkStatuses::DONE)->orWhereNull('work_status');
            })
            ->whereIn('visits_schedule.type', [VisitTypes::REGULAR, VisitTypes::ACCIDENT])
            ->get();
    }

    public function replicateToDate(Shift $shift, string $date): Shift
    {
        $newShift = $shift->replicate();
        $newShift->date = $date;
        $newShift->save();

        return $newShift;
    }

    public function getTeamMembers(Shift $shift): \Illuminate\Support\Collection
    {
        return $shift->shiftAttendance
            ->filter(fn($attendance) => $attendance->getEmployeeId() !== $shift->getSupervisorId())
            ->map(fn($attendance) => $attendance->employee)
            ->filter()
            ->values();
    }

    public function getEarliestVisitStart(Shift $shift): ?VisitsSchedule
    {
        return $shift->visits()
            ->whereNotNull('work_start_datetime')
            ->orderBy('work_start_datetime', 'asc')
            ->first();
    }

   
    public function getLatestVisitEnd(Shift $shift): ?VisitsSchedule
    {
        return $shift->visits()
            ->whereNotNull('work_end_datetime')
            ->orderBy('work_end_datetime', 'desc')
            ->first();
    }
}