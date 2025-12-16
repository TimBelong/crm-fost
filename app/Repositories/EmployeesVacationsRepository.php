<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\EmployeesVacation;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EmployeesVacationsRepository extends AbstractRepository
{
    public function all(): Collection|array
    {
        return EmployeesVacation::all();
    }

    public function find($id): Collection|array|null|Model|EmployeesVacation
    {
        return EmployeesVacation::with(['employee'])->find($id);
    }

    public function create($attributes): Model
    {
        return EmployeesVacation::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return EmployeesVacation::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return EmployeesVacation::find($id)->delete();
    }

    public function getEvents(
        int $employeeId,
        Carbon $dateFrom = null,
        Carbon $dateTo = null
    ): string {
        if ($dateFrom === null) {
            $dateFrom = now()->startOfMonth();
        } else {
            $dateFrom = Carbon::parse($dateFrom)->startOfMonth();
        }

        if ($dateTo === null) {
            $dateTo = clone $dateFrom;
            $dateTo = $dateTo->endOfMonth();
        } else {
            $dateTo = Carbon::parse($dateTo)->endOfMonth();
        }

        $vocations = EmployeesVacation::query()
            ->where('employee_id', $employeeId)
            ->where(function ($query) use ($dateFrom, $dateTo) {
                $query->whereBetween('from', [$dateFrom, $dateTo])
                    ->orWhereBetween('to', [$dateFrom, $dateTo])
                    ->orWhere(function ($q) use ($dateFrom, $dateTo) {
                        $q->where('from', '<=', $dateFrom)
                            ->where('to', '>=', $dateTo);
                    });
            })
            ->get();

        $events = [];

        foreach ($vocations as $vocation) {
            $events[] = [
                'id' => $vocation->getId(),
                'title' => __('Vacation'),
                'start' => $vocation->getFrom()->format('Y-m-d'),
                'end' => $vocation->getTo()->addDay()->format('Y-m-d'), // FullCalendar expects exclusive end date
                'backgroundColor' => '#0d6efd',
                'borderColor' => '#0d6efd',
                'extendedProps' => [
                    'vocation_id' => $vocation->getId(),
                    'employee_id' => $vocation->getEmployeeId(),
                    'employee_name' => $vocation->employee->getFullName(),
                    'from' => $vocation->getFrom()->format('d.m.Y'),
                    'to' => $vocation->getTo()->format('d.m.Y'),
                    'days' => $vocation->getFrom()->diffInDays($vocation->getTo()) + 1
                ]
            ];
        }

        return json_encode($events);
    }

    public function getByEmployeeId(int $employeeId): Collection|array
    {
        return EmployeesVacation::where('employee_id', $employeeId)
            ->orderBy('from', 'desc')
            ->get();
    }

    public function checkOverlap(int $employeeId, Carbon $from, Carbon $to, ?int $excludeId = null): bool
    {
        $query = EmployeesVacation::where('employee_id', $employeeId)
            ->where(function ($query) use ($from, $to) {
                $query->whereBetween('from', [$from, $to])
                    ->orWhereBetween('to', [$from, $to])
                    ->orWhere(function ($q) use ($from, $to) {
                        $q->where('from', '<=', $from)
                            ->where('to', '>=', $to);
                    });
            });

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}