<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\CalendarModes;
use App\Enums\FileTypes;
use App\Enums\OrderTypes;
use App\Enums\OrderWorkStatuses;
use App\Enums\PhotoStatuses;
use App\Enums\VisitsListModes;
use App\Enums\VisitTypes;
use App\Filters\VisitsScheduleFilters;
use App\Models\OrderHasVisits;
use App\Models\Orders;
use App\Models\Shift;
use App\Models\User;
use App\Models\VisitsSchedule;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class VisitsScheduleRepository extends AbstractRepository
{
    /**
     * @return VisitsSchedule[]|Collection
     */
    public function all(): Collection|array
    {
        return VisitsSchedule::all();
    }

    /**
     * @return Collection|VisitsSchedule[]
     */
    public function getVisitsForDay(string $type, ?Carbon $date = null): Collection|array
    {
        if ($date === null) {
            $date = now();
        } else {
            $date = Carbon::parse($date);
        }

        $from = (clone $date)->startOfDay();
        $to = (clone $date)->endOfDay();

        return VisitsSchedule::whereBetween('date', [$from, $to])->where('type', $type)->get();
    }

    /**
     * @return Collection|VisitsSchedule[]
     */
    public function freezerCleaningVisitsWithoutOrders(): Collection|array
    {
        return VisitsSchedule::query()
            ->where('type', VisitTypes::CLEANING_FREEZERS)
            ->doesntHave('activeOrders')
            ->with(['orders', 'company', 'clientBranch'])
            ->get();
    }

    public function approve(VisitsSchedule $visit, bool $isApproved, string $approvedBy): void
    {
        if ($approvedBy === 'manager') {
            $visit->setManagerApproved((int)$isApproved);
        } elseif ($approvedBy === 'admin') {
            $visit->setClientApproved((int)$isApproved);
        }

        $visit->save();
    }

    public function getEvents(
        Carbon $dateFrom = null,
        Carbon $dateTo = null,
        ?int $branchId = null,
        ?string $visitType = null,
        ?int $clientId = null
    ) {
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

        $visitsQuery = VisitsSchedule::query();

        $visitsQuery->leftJoin('client_branches', 'client_branches.id', '=', 'visits_schedule.client_branch_id')
            ->leftJoin('clients', 'clients.id', '=', 'client_branches.client_id')
            ->leftJoin('order_has_visits', 'order_has_visits.visit_id', '=', 'visits_schedule.id')
            ->leftJoin('orders', 'orders.id', '=', 'order_has_visits.order_id')
            ->leftJoin('employees', 'employees.id', '=', 'visits_schedule.employee_id')
            ->selectRaw(
                'visits_schedule.id as visit_id, 
                visits_schedule.date as start,
                visits_schedule.type as status,
                visits_schedule.employee_id,
                concat(client_branches.number, " | ", clients.name, " | ", client_branches.city, ", ", client_branches.address) as title,
                COUNT(DISTINCT orders.id) as orders_count,
                IF(visits_schedule.employee_id IS NOT NULL, "#008000", "#97a8b9") as backgroundColor'
            )
            ->where('date', '>=', $dateFrom)
            ->where('date', '<=', $dateTo)
            ->groupBy(
                'visits_schedule.id',
                'visits_schedule.date',
                'visits_schedule.type',
                'visits_schedule.employee_id',
                'client_branches.number',
                'clients.name',
                'client_branches.city',
                'client_branches.address'
            );

        if (!empty($branchId)) {
            $visitsQuery->where('visits_schedule.client_branch_id', '=', $branchId);
        }

        if (!empty($visitType)) {
            $visitsQuery->where('visits_schedule.type', '=', $visitType);
        }

        if (!Auth::user()->hasAnyRole(['administrator', 'superadmin'])) {
            $visitsQuery->where('client_branches.client_id', Auth::user()->client->id);
        } elseif (!empty($clientId)) {
            $visitsQuery->where('client_branches.client_id', '=', $clientId);
        }

        if (auth()->user()->hasRole('client')) {
            $visitsQuery->where('client_branches.client_id', auth()->user()->client_id);
        }

        $visits = $visitsQuery->get()->map(function ($visit) {
            return [
                'visit_id' => $visit->visit_id,
                'start' => $visit->start,
                'title' => $visit->title,
                'backgroundColor' => $visit->backgroundColor,
                'borderColor' => $visit->backgroundColor,
                'className' => $visit->employee_id ? 'visit-assigned' : 'visit-unassigned',
                'extendedProps' => [
                    'visit_id' => $visit->visit_id,
                    'status' => $visit->status,
                    'status_label' => VisitTypes::getLabel($visit->status),
                    'orders_count' => $visit->orders_count,
                ],
            ];
        })->toJson();

        return $visits;
    }

    public function find($id): Model|Collection|VisitsSchedule|array|null
    {
        $visitQuery = VisitsSchedule::query()->with(['activeOrders', 'visitFiles', 'employee', 'outOfOrderFiles']);
        $visitQuery
            ->select('visits_schedule.*')
            ->leftJoin('order_has_visits', 'order_has_visits.visit_id', '=', 'visits_schedule.id')
            ->leftJoin('orders', 'orders.id', '=', 'order_has_visits.order_id');

        if (Auth::user()?->hasRole('client')) {
            $visitQuery
                ->leftJoin('client_branches', 'client_branches.id', '=', 'visits_schedule.client_branch_id')
                ->where('client_branches.client_id', Auth::user()->client->id);
        }

        return $visitQuery->where('visits_schedule.id', $id)->first();
    }

    public function findById(int $id): VisitsSchedule|Model|null
    {
        return VisitsSchedule::query()
            ->select(['visits_schedule.*'])
            ->with(
                [
                    'clientBranch.client',
                    'activeOrders.files' => fn($q) => $q->select(
                        [
                            'id',
                            'uuid',
                            'extension',
                            'storage_type',
                            'relation_type',
                            'relation_id',
                            'order_status',
                            'type',
                        ]
                    )
                        ->where('type', FileTypes::ORDER_VISIT)
                        ->whereIn('order_status', [PhotoStatuses::BEFORE, PhotoStatuses::AFTER]),
                ]
            )->where('id', $id)->first();
    }

    public function findByDate(int $branchId, Carbon $date, string $type): VisitsSchedule|Model|null
    {
        return VisitsSchedule::query()
            ->where('date', $date)
            ->where('client_branch_id', $branchId)
            ->where('type', $type)
            ->first();
    }

    public function create($attributes): Model|VisitsSchedule
    {
        return VisitsSchedule::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return VisitsSchedule::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return VisitsSchedule::find($id)->delete();
    }

    public function search(
        string $term,
        int $page = 1,
        ?int $branchId = null,
        ?string $orderType = null,
        ?string $visitsListMode = null
    ): array {
        $query = VisitsSchedule::query()
            ->select(
                [
                    'visits_schedule.id',
                    DB::raw('DATE_FORMAT(visits_schedule.date, "%d.%m.%Y") AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    searchDates($builder, 'visits_schedule', 'date', $term);
                }
            })
            ->orderBy('visits_schedule.date');

        if ($branchId !== null) {
            $query->where('visits_schedule.client_branch_id', '=', $branchId);
        }

        $visitType = match ($orderType) {
            OrderTypes::ACCIDENT => VisitTypes::ACCIDENT,
            OrderTypes::CUMULATIVE => VisitTypes::CUMULATIVE,
            OrderTypes::REGULAR => VisitTypes::REGULAR,
            default => null
        };

        if ($visitType !== null) {
            $query->where('visits_schedule.type', '=', $visitType);
        }

        if ($visitsListMode === VisitsListModes::FUTURE || $visitsListMode === null) {
            $query->where('visits_schedule.date', '>=', now()->format('Y-m-d'));
        } elseif ($visitsListMode === VisitsListModes::PAST) {
            $query->where('visits_schedule.date', '<', now()->format('Y-m-d'));
        }

        return selectList($query, $page);
    }

    public function getVisitByBranchId(int $branchId, Carbon $date, ?User $user = null): ?VisitsSchedule
    {
        /** @var VisitsSchedule $visit */
        $visitQuery = VisitsSchedule::query()
            ->select(['visits_schedule.*'])
            ->with(
                [
                    'visitFiles',
                    'clientBranch.client',
                    'outOfOrderFiles',
                    'activeOrders.files' => fn($q) => $q->select(
                        [
                            'id',
                            'uuid',
                            'extension',
                            'storage_type',
                            'relation_type',
                            'relation_id',
                            'order_status',
                            'type',
                        ]
                    )->where('type', FileTypes::ORDER_VISIT)->whereIn(
                        'order_status',
                        [PhotoStatuses::BEFORE, PhotoStatuses::AFTER]
                    ),
                ]
            )
            ->where('visits_schedule.client_branch_id', $branchId)
            ->where('visits_schedule.date', '=', $date->format('Y-m-d'));

        if ($user !== null) {
            $visitQuery
                ->leftJoin('employees', 'employees.id', '=', 'visits_schedule.employee_id')
                ->where('employees.user_id', $user->getId());
        }

        $visit = $visitQuery->first();

        return $visit;
    }

    public function getVisitsByType(string $type, Carbon $date): Collection
    {
        return VisitsSchedule::with
        (
            [
                'clientBranch',
                'activeOrders' => function ($query) {
                    $query->where('work_status', '!=', OrderWorkStatuses::DONE);
                },
                'shifts',
            ]
        )
            ->where('type', $type)
            ->whereMonth('date', $date->month)
            ->whereYear('date', $date->year)
            ->orderBy('date', 'asc')
            ->get();
    }

    public function getVisitsByTypeAndDate(string $type, Carbon $date): Collection
    {
        return VisitsSchedule::with(
            [
                'clientBranch',
                'activeOrders' => function ($query) {
                    $query->where('work_status', '!=', OrderWorkStatuses::DONE);
                },
                'shifts',
            ]
        )
            ->where('type', $type)
            ->whereDate('date', $date)
            ->orderBy('date', 'asc')
            ->get();
    }

    public function getVisitByEmployeeId(int $employeeId, ?Carbon $date = null): Collection|array
    {
        $query = VisitsSchedule::query()
            ->select(['visits_schedule.*'])
            ->with(
                [
                    'clientBranch.client',
                    'activeOrders.files' => fn($q) => $q->select(
                        [
                            'id',
                            'uuid',
                            'extension',
                            'storage_type',
                            'relation_type',
                            'relation_id',
                            'order_status',
                            'type',
                        ]
                    )
                        ->where('type', FileTypes::ORDER_VISIT)
                        ->whereIn('order_status', [PhotoStatuses::BEFORE, PhotoStatuses::AFTER]),
                ]
            )->where('visits_schedule.employee_id', $employeeId);

        if ($date !== null) {
            $query->where('visits_schedule.date', '=', $date->format('Y-m-d'));
        }

        return $query->get();
    }

    public function addOrder(?int $visitId, ?int $orderId): Model|OrderHasVisits
    {
        return OrderHasVisits::firstOrCreate(
            [
                'visit_id' => $visitId,
                'order_id' => $orderId,
            ]
        );
    }

    public function findClosest(Orders $order): VisitsSchedule|Model|null
    {
        return $order->visits()
            ->whereDate('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')
            ->first();
    }

    public function getWorkersQty(VisitsSchedule $visit): int
    {
        return $visit->firstShift()?->shiftAttendance()->count() ?? 0;
    }

    public function getWorkersQtyByVisitId(int $visitId): int
    {
        $visit = $this->findById($visitId);

        if (!$visit instanceof VisitsSchedule) {
            return 0;
        }

        return $this->getWorkersQty($visit);
    }

    public function updateClosestVisit(Orders $order): bool
    {
        $closestVisit = $order->visits()
            ->whereDate('date', '>=', now()->format('Y-m-d'))
            ->orderBy('date')
            ->first();

        if ($closestVisit instanceof VisitsSchedule === false) {
            throw (new ModelNotFoundException())->setModel(VisitsSchedule::class);
        }

        return $this->update(
            $closestVisit->getId(),
            [
                'date' => now()->format('Y-m-d'),
            ]
        );
    }

    public function filteredAll(VisitsScheduleFilters $filters): LengthAwarePaginator
    {
        $query = VisitsSchedule::query()->with(['activeOrders', 'visitFiles', 'employee', 'outOfOrderFiles']);

        return VisitsSchedule::filter($query, $filters)
            ->paginate(perPage: $filters->pageSize, page: $filters->page);
    }

    public function getByMonth(int $year, int $month): Collection
    {
        $start = Carbon::create($year, $month, 1)->startOfMonth();
        $end = Carbon::create($year, $month, 1)->endOfMonth();

        return VisitsSchedule::query()
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('date')
            ->get();
    }

    public function getVisitsByMonthGrouped(int $year, int $month): array
    {
        $visits = $this->getByMonth($year, $month);
        $types = array_keys(VisitTypes::$list);
        $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;

        $visitsByDayAndType = collect(range(1, $daysInMonth))->mapWithKeys(function ($day) use ($visits, $types) {
            $byType = $visits
                ->filter(fn($v) => Carbon::parse($v->date)->day === $day)
                ->groupBy('type');
            foreach ($types as $type) {
                $byType->put($type, $byType->get($type, collect()));
            }

            return [$day => $byType];
        });

        $visitsTypeMaxCount = collect($types)->mapWithKeys(function ($type) use ($visitsByDayAndType) {
            return [$type => $visitsByDayAndType->max(fn($byType) => $byType->get($type, collect())->count())];
        });

        return [
            'visitsByDayAndType' => $visitsByDayAndType,
            'visitsTypeMaxCount' => $visitsTypeMaxCount,
        ];
    }

    public function getVisitsByTypeFromDate(string $type, Carbon $fromDate): Collection
    {
        return VisitsSchedule::with
        (
            [
                'clientBranch',
                'activeOrders' => function ($query) {
                    $query->where('work_status', '!=', OrderWorkStatuses::DONE);
                },
                'shifts',
            ]
        )
            ->where('type', $type)
            ->where('date', '>=', $fromDate->format('Y-m-d'))
            ->orderBy('date', 'asc')
            ->get();
    }

    public function getVisitsForDate(Carbon $date): Collection
    {
        return VisitsSchedule::whereDate('date', $date->format('Y-m-d'))
            ->with(['shifts.shiftAttendance'])
            ->get();
    }

    public function getRegularVisitsWithIncompleteOrders(array $visitIds, array $processedVisitIds = []): Collection
    {
        return VisitsSchedule::query()
            ->whereIn('id', $visitIds)
            ->whereNotIn('id', $processedVisitIds)
            ->where('type', VisitTypes::REGULAR)
            ->with([
                       'orders' => function ($query) {
                           $query->where('work_status', '!=', OrderWorkStatuses::DONE);
                       },
                   ])
            ->get();
    }

    public function updateVisitDate(int $visitId, Carbon $newDate): int
    {
        return VisitsSchedule::where('id', $visitId)
            ->update(['date' => $newDate->format('Y-m-d')]);
    }

    public function hasChildVisitOnDate(int $parentVisitId, string $date): bool
    {
        return VisitsSchedule::where('parent_visit_id', $parentVisitId)
            ->where('date', $date)
            ->exists();
    }

    public function replicateWithServices(VisitsSchedule $originalVisit, string $newDate): VisitsSchedule
    {
        $newVisit = $originalVisit->replicate();
        $newVisit->date = $newDate;
        $newVisit->parent_visit_id = $originalVisit->id;
        $newVisit->save();

        foreach ($originalVisit->services as $service) {
            $newService = $service->replicate();
            $newService->visit_schedule_id = $newVisit->id;
            $newService->save();
        }

        return $newVisit;
    }

    public function getFilteredVisits(
        string $visitType,
        Carbon $date,
        string $viewMode,
        string $searchTerm = ''
    ): Collection {
        $query = VisitsSchedule::with(
            [
                'clientBranch.client',
                'activeOrders' => function ($query) {
                    $query->where('work_status', '!=', OrderWorkStatuses::DONE);
                },
                'shifts',
            ]
        )->where('type', $visitType);

        if (in_array($visitType, [VisitTypes::REGULAR, VisitTypes::ACCIDENT], true)) {
            $query->whereDate('date', '>=', $date->copy()->startOfMonth());
        } elseif ($viewMode === CalendarModes::DAY) {
            $query->whereDate('date', $date->addDay());
        } else {
            $query->whereMonth('date', $date->month)
                ->whereYear('date', $date->year);
        }

        if (!empty($searchTerm)) {
            $query->whereHas('clientBranch', function ($q) use ($searchTerm) {
                $q->where(function ($query) use ($searchTerm) {
                    $query->where('number', 'like', '%' . $searchTerm . '%')
                        ->orWhere('address', 'like', '%' . $searchTerm . '%')
                        ->orWhere('city', 'like', '%' . $searchTerm . '%');
                })
                    ->orWhereHas('client', function ($clientQuery) use ($searchTerm) {
                        $clientQuery->where('name', 'like', '%' . $searchTerm . '%');
                    });
            });
        }

        $query->whereDoesntHave('shifts');

        $query->whereHas('activeOrders', function ($q) {
            $q->where(function ($query) {
                $query->where('work_status', '!=', OrderWorkStatuses::DONE)
                    ->orWhereNull('work_status');
            });
        });

        return $query->orderBy('date', 'asc')->get();
    }

    /**
     * Check if visit has shift discount and visit type is cumulative
     */
    public function hasVisitDiscount(?int $visitId): bool
    {
        if (!$visitId) {
            return false;
        }

        $visit = $this->findById($visitId);
        if (!$visit) {
            return false;
        }

        if ($visit->getType() !== VisitTypes::CUMULATIVE) {
            return false;
        }

        $shift = $visit->firstShift();
        if (!$shift) {
            return false;
        }

        return $shift->getHasDiscount();
    }
}