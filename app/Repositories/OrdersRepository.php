<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\OrderStatuses;
use App\Enums\OrderTypes;
use App\Enums\OrderWorkStatuses;
use App\Enums\VisitTypes;
use App\Exceptions\Repositories\RepositoryException;
use App\Filters\Api\OrderFilters;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class OrdersRepository extends AbstractRepository
{
    /**
     * @return Orders[]|Collection
     */
    public function all(): Collection|array
    {
        return Orders::all();
    }

    public function find($id): Model|Collection|Orders|array|null
    {
        return Orders::query()->with(['files', 'materials'])->find($id);
    }

    /**
     * @return Orders[]|Collection
     */
    public function findCumulativeOrders(): array|Collection
    {
        return Orders::where('orders.type', OrderTypes::CUMULATIVE)->get();
    }

    public function count(?string $type = null, array $statuses = [], ?int $companyId = null, ?Carbon $dateFrom = null, ?Carbon $dateTo = null): int
    {
        if ($companyId === null) {
            return 0;
        }

        $ordersQuery = Orders::query();

        if ($type !== null) {
            $ordersQuery->where('orders.type', $type);
        }

        if (!empty($statuses)) {
            $ordersQuery->whereIn('orders.status', $statuses);
        }

        if ($dateFrom !== null && $dateTo !== null) {
            $ordersQuery->whereBetween('orders.created_at', [$dateFrom, $dateTo]);
        }

        $ordersQuery->where('orders.company_id', $companyId);

        if (Auth::user()->hasRole('client')) {
            $ordersQuery->leftJoin('client_branches', 'client_branches.id', '=', 'orders.client_branch_id')
                ->where('client_branches.client_id', Auth::user()->client_id);
        }

        return $ordersQuery->count();
    }

    public function create($attributes): Model|Orders
    {
        return Orders::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Orders::find($id)->update($attributes);
    }

    public function findByNumber(string $number): Model|Orders|null
    {
        return Orders::query()
            ->where('order_number', $number)
            ->first();
    }

    public function updateWorkStatus(int $id, string $workStatus): Orders
    {
        $order = $this->find($id);
        $order->setWorkStatus($workStatus);
        $order->save();

        return $order;
    }

    /**
     * @throws Throwable
     * @throws RepositoryException
     */
    public function delete($id): ?bool
    {
        $order = $this->find($id);
        $visits = $order->visits()->get();

        if ($visits->count() > 1) {
            throw new RepositoryException(__('Orders has more than one visit. Visits: :visits', [
                'visits' => $visits->map(function (VisitsSchedule $visit) {
                    return Carbon::parse($visit->getDate())->tz(config('app.timezone_display'))->format('d.m.Y');
                })->implode(', '),
            ]));
        }

        /** @var VisitsSchedule $orderVisit */
        $orderVisit = $visits->first();

        if ($orderVisit->getWorkStartDatetime() !== null && $orderVisit->getWorkEndDatetime() === null) {
            throw new RepositoryException(__('Visit :date has already started.', [
                'date' => $orderVisit->getWorkStartDatetime()
                    ->tz(config('app.timezone_display'))
                    ->format('d.m.Y H:i'),
            ]));
        }

//        if ($orderVisit->getStatus() !== VisitStatuses::NEW) {
//            throw new RepositoryException(__('Visit :date has :status status.', [
//                'date' => Carbon::parse($orderVisit->getDate())->format('d.m.Y'),
//                'status' => VisitStatuses::getLabel($orderVisit->getStatus()),
//            ]));
//        }

        if ($orderVisit->getWorkEndDatetime() !== null) {
            throw new RepositoryException(__('Visit :date is locked.', [
                'date' => Carbon::parse($orderVisit->getDate())
                    ->tz(config('app.timezone_display'))
                    ->format('d.m.Y'),
            ]));
        }

        if ($visits->contains(fn(VisitsSchedule $visit) => $visit->hasInvoice())) {
            throw new RepositoryException(__('Cannot delete order: at least one visit is invoiced.'));
        }

        DB::beginTransaction();

        try {
            $order->delete();
            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            throw new RepositoryException(__('Failed to delete order.'));
        }

        return true;
    }

    public function search(string $term, int $page = 1, ?int $branchId = null, ?string $visitType = null): array
    {
        $query = Orders::query()
            ->select(
                [
                    'orders.id',
                    DB::raw('orders.order_number AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('orders.order_number', 'like', '%' . $term . '%');
                }
            });

        if ($branchId !== null) {
            $query->where('orders.client_branch_id', '=', $branchId);
        }

        $orderType = match ($visitType) {
            VisitTypes::ACCIDENT => VisitTypes::ACCIDENT,
            VisitTypes::CUMULATIVE => VisitTypes::CUMULATIVE,
            VisitTypes::REGULAR => VisitTypes::REGULAR,
            default => null
        };

        if ($orderType !== null) {
            $query->where('orders.type', '=', $orderType);
        }

        return selectList($query, $page);
    }

    public function getOrdersByVisitId(int $visitId, Carbon $date): Collection|array
    {
        $dateStart = $date->copy()->startOfDay();
        $dateEnd = $date->copy()->endOfDay();

        $visitRepository = app(VisitsScheduleRepository::class);
        $visit = $visitRepository->findById($visitId);

        $orders = $visit->activeOrdersWithParent();

        return $orders;
    }

    public function visitActiveOrders(int $visitId): Collection|array
    {
        $visitRepository = app(VisitsScheduleRepository::class);
        $visit = $visitRepository->findById($visitId);

        $orders = $visit->activeOrdersWithParent();

        if ($visit->getParentId() !== null) {
            $parentVisit = $visitRepository->findById($visit->getParentId());
            $orders = $orders->merge($parentVisit->activeOrdersWithParent());
        }

        return $orders;
    }

    public function filteredAll(OrderFilters $filters): LengthAwarePaginator
    {
        $query = Orders::filter(Orders::query()->select(['orders.*']), $filters);

        return $query->paginate(perPage: $filters->pageSize, page: $filters->page);
    }

    public function searchPopularNotes(string $text = ''): array
    {
        $query = Orders::query()
            ->select('note')
            ->whereNotNull('note')
            ->where('note', '!=', '');

        if (!empty($text)) {
            $query->where('note', 'like', $text . '%');
        }

        $res = $query->groupBy('note')
            ->orderByRaw('COUNT(*) DESC')
            ->limit(5)
            ->pluck('note')
            ->toArray();

        return $res;
    }

    public function ordersWithoutClientNotificationEmailQuery(): Builder
    {
        $query = Orders::query()
            ->where(function ($query) {
                $query->whereNull('orders.client_notification_mail')
                    ->orWhere('orders.client_notification_mail', '')
                    ->orWhere('orders.client_notification_mail', 'like', '%@Olidl.cz');
            })
            ->where('orders.created_at', '>', Carbon::parse('01.04.2025'));

        if (Auth::user()->getActiveCompanyId() !== null) {
            $query->where('orders.company_id', Auth::user()->getActiveCompanyId());
        } else {
            $query->where('orders.company_id', '=', -1);
        }

        return $query;
    }

    public function findOrdersWithEmptyNotificationEmail(): Collection
    {
        return $this->ordersWithoutClientNotificationEmailQuery()
            ->orderBy('orders.created_at', 'desc')
            ->get();
    }

    public function countOrdersWithoutNotificationMail(): int
    {
        return $this->ordersWithoutClientNotificationEmailQuery()->count();
    }

    public function updateClientNotificationEmail(int $orderId, string $email): Orders
    {
        $order = $this->find($orderId);
        $order->setClientNotificationMail($email);
        $order->save();

        return $order;
    }

    public function updateUntilDateForIncompleteOrders(VisitsSchedule $visit, Carbon $newDate): int
    {
        return $visit->orders()
            ->where('work_status', '!=', OrderWorkStatuses::DONE)
            ->update(['until_date' => $newDate->format('Y-m-d')]);
    }

    public function countWorkStatusNotDone(?int $companyId = null, ?Carbon $dateFrom = null, ?Carbon $dateTo = null): int
    {
        if ($companyId === null) {
            return 0;
        }

        $query = Orders::query()
            ->where('orders.company_id', $companyId)
            ->where('orders.work_status', '!=', OrderWorkStatuses::DONE)
            ->whereNotNull('orders.until_date')
            ->whereRaw('NOW() > orders.until_date');

        if ($dateFrom !== null && $dateTo !== null) {
            $query->whereBetween('orders.until_date', [$dateFrom, $dateTo]);
        }

        if (Auth::user()->hasRole('client')) {
            $query->leftJoin('client_branches', 'client_branches.id', '=', 'orders.client_branch_id')
                ->where('client_branches.client_id', Auth::user()->client_id);
        }

        return $query->count();
    }
}