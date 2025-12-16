<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Enums\TicketStatuses;
use App\Enums\TicketTypes;
use App\Models\Employees;
use App\Models\Tickets;
use Carbon\Carbon;
use DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class TicketsRepository extends AbstractRepository
{
    private static array $statusColors = [
        TicketStatuses::OPEN => '#0d6efd',
        TicketStatuses::IN_PROGRESS => '#ffc107',
        TicketStatuses::RESOLVED => '#198754',
        TicketStatuses::CLOSED => '#6c757d',
        TicketStatuses::REOPENED => '#6f42c1',
    ];

    private static array $expiredStatuses = [
        TicketStatuses::OPEN,
        TicketStatuses::IN_PROGRESS,
        TicketStatuses::REOPENED,
    ];

    private static array $statusLabels = [];

    public function __construct()
    {
        self::$statusLabels = array_map(function ($status) {
            return TicketStatuses::getLabel($status);
        }, array_keys(self::$statusColors));
    }

    public function all(): Collection|array
    {
        return Tickets::all();
    }

    public function find($id): Collection|array|null|Model|Tickets
    {
        return Tickets::with(['departments', 'assignedTo', 'attachments', 'comments'])->find($id);
    }

    public function create($attributes): Model
    {
        return Tickets::create($attributes);
    }

    public function update($id, array $attributes): bool|null
    {
        return Tickets::find($id)->update($attributes);
    }

    public function delete($id): ?bool
    {
        return Tickets::find($id)->delete();
    }

    public function setExpired(int $id): bool
    {
        $ticket = $this->find($id);
        $ticket->setExpired(true);

        return $ticket->save();
    }

    public function insert(
        array $attributes,
        ?array $departmentsId = [],
        ?array $assigneesId = [],
        array|\Illuminate\Support\Collection|null $attachments = [],
        array|\Illuminate\Support\Collection|null $comments = []
    ): Model|Tickets {
        /** @var Tickets $ticket */
        $ticket = Tickets::query()->create($attributes);

        if (!empty($departmentsId)) {
            $ticket->departments()->sync(Arr::pluck($departmentsId, 'id'));
        }

        if (!empty($assigneesId)) {
            $ticket->assignedTo()->sync(Arr::pluck($assigneesId, 'id'));
        }

        if (!empty($attachments)) {
            $ticket->attachments()->saveMany($attachments);
        }

        if (!empty($comments)) {
            $ticket->comments()->saveMany($comments);
        }

        return $ticket;
    }

    public function updateStatus($ticketId, string $status): bool
    {
        /** @var Tickets $ticket */
        $ticket = $this->find($ticketId);
        $ticket->setStatus($status);

        return $ticket->save();
    }

    public function updateWithRelations(
        int $ticketId,
        array $attributes,
        ?array $departmentsId = [],
        ?array $assigneesId = [],
        array|\Illuminate\Support\Collection|null $attachments = [],
        array|\Illuminate\Support\Collection|null $comments = []
    ): Model|Tickets {
        /** @var Tickets $ticket */
        $ticket = Tickets::find($ticketId);
        $ticket->update($attributes);

        if (!empty($departmentsId)) {
            $ticket->departments()->sync(Arr::pluck($departmentsId, 'id'));
        }

        if (!empty($assigneesId)) {
            $ticket->assignedTo()->sync(Arr::pluck($assigneesId, 'id'));
        }

        if (!empty($attachments)) {
            $ticket->attachments()->saveMany($attachments);
        }

        if (!empty($comments)) {
            $ticket->comments()->saveMany($comments);
        }

        // Reload relationships to ensure the latest state
        $ticket->load(['departments', 'assignedTo', 'attachments', 'comments', 'creator', 'supervisor']);

        return $ticket;
    }

    public function getTicketsStats(
        ?string $statusName = null,
        ?int $supervisorId = null,
        ?int $assigneeId = null,
        ?int $companyId = null,
        ?int $departmentId = null,
        ?int $creatorId = null,
        bool $isExpired = false,
        string $status = null
    ): int {
        $queryBuilder = Tickets::query();

        // Apply the same joins and role-based filters as in TicketsFilters
        $queryBuilder->leftJoin('ticket_has_assignees', 'tickets.id', '=', 'ticket_has_assignees.ticket_id')
            ->leftJoin('employees as assignees', 'ticket_has_assignees.employee_id', '=', 'assignees.id')
            ->leftJoin('ticket_has_departments', 'tickets.id', '=', 'ticket_has_departments.ticket_id')
            ->leftJoin('departments', 'ticket_has_departments.department_id', '=', 'departments.id')
            ->leftJoin('users as creators', 'tickets.created_by', '=', 'creators.id')
            ->leftJoin('employees as supervisors', 'tickets.supervisor_id', '=', 'supervisors.id');

        // Apply role-based filters (same as in DataTable)
        $queryBuilder = $this->applyRoleFilters($queryBuilder);

        if ($statusName !== null) {
            $queryBuilder->where('tickets.status', $statusName);
        }

        if ($creatorId !== null) {
            $queryBuilder->where('tickets.created_by', $creatorId);
        }

        if ($supervisorId !== null) {
            $queryBuilder->where('tickets.supervisor_id', $supervisorId);
        }

        if ($assigneeId !== null) {
            $queryBuilder->whereHas('assignedTo', function ($query) use ($assigneeId) {
                $query->where('employee_id', $assigneeId);
            });
        }

        if ($companyId !== null) {
            $queryBuilder->where('tickets.company_id', $companyId);
        }

        if ($departmentId !== null) {
            $queryBuilder->whereHas('departments', function ($query) use ($departmentId) {
                $query->where('department_id', '=', $departmentId);
            });
        }

        if (TicketStatuses::EXPIRED === $status) {
            $queryBuilder
                ->where('tickets.expired', true)
                ->whereIn('tickets.status', [
                    TicketStatuses::OPEN,
                    TicketStatuses::IN_PROGRESS,
                    TicketStatuses::REOPENED,
                ]);
        } elseif ($status !== null) {
            $queryBuilder->where('tickets.status', $status);
        }

        if ($isExpired) {
            $queryBuilder
                ->where('tickets.expired', true)
                ->whereIn('tickets.status', [
                    TicketStatuses::OPEN,
                    TicketStatuses::IN_PROGRESS,
                    TicketStatuses::REOPENED,
                ]);
        }

        return $queryBuilder->distinct()->count('tickets.id');
    }

    public function getEvents(
        Carbon $dateFrom = null,
        Carbon $dateTo = null,
        ?int $companyId = null,
        ?int $supervisorId = null,
        ?int $assigneeId = null,
        ?int $departmentId = null,
        ?int $creatorId = null,
        ?string $status = null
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

        $queryBuilder = Tickets::query();

        $queryBuilder->leftJoin('employees as supervisor', 'supervisor.id', '=', 'tickets.supervisor_id')
            ->leftJoin('ticket_has_assignees', 'ticket_has_assignees.ticket_id', '=', 'tickets.id')
            ->leftJoin('employees as assignees', 'assignees.id', '=', 'ticket_has_assignees.employee_id')
            ->selectRaw(
                'tickets.id as ticket_id, 
                tickets.due_date as start,
                tickets.title as title,
                tickets.status as status,
                CASE tickets.status 
                    ' . implode(' ', array_map(function ($status, $label) {
                        return 'WHEN "' . $status . '" THEN "' . $label . '"';
                    }, array_keys(self::$statusColors), self::$statusLabels)) . '
                    ELSE tickets.status
                END as status_label,
                CONCAT(COALESCE(supervisor.first_name, ""), " ", COALESCE(supervisor.last_name, "")) as supervisor_name,
                GROUP_CONCAT(DISTINCT CONCAT(COALESCE(assignees.first_name, ""), " ", COALESCE(assignees.last_name, "")) SEPARATOR ", ") as assignees_list,
                CASE
                    WHEN ((tickets.due_date < NOW()) and tickets.status in ("' . implode('","', self::$expiredStatuses) . '")) THEN "#880808"
                    ELSE (CASE tickets.status 
                        ' . implode(' ', array_map(function ($status, $color) {
                            return 'WHEN "' . $status . '" THEN "' . $color . '"';
                        }, array_keys(self::$statusColors), self::$statusColors)) . '
                        ELSE "#6c757d"
                    END)
                END as backgroundColor'
            )
            ->where('due_date', '>=', $dateFrom)
            ->where('due_date', '<=', $dateTo);

        $queryBuilder = $this->applyRoleFilters($queryBuilder);

        if (!empty($companyId)) {
            $queryBuilder->where('tickets.company_id', '=', $companyId);
        }

        if (!empty($supervisorId)) {
            $queryBuilder->where('tickets.supervisor_id', '=', $supervisorId);
        }

        if (!empty($assigneeId)) {
            $queryBuilder->whereHas('assignedTo', function ($query) use ($assigneeId) {
                $query->where('employee_id', '=', $assigneeId);
            });
        }

        if (!empty($departmentId)) {
            $queryBuilder->whereHas('departments', function ($query) use ($departmentId) {
                $query->where('department_id', '=', $departmentId);
            });
        }

        if (!empty($creatorId)) {
            $queryBuilder->where('tickets.created_by', '=', $creatorId);
        }

        if (!empty($status)) {
            $queryBuilder->where('tickets.status', '=', $status);
        }

        $queryBuilder->groupBy(
            'tickets.id',
            'tickets.due_date',
            'tickets.title',
            'tickets.status',
            'supervisor.first_name',
            'supervisor.last_name'
        );

        return json_encode($queryBuilder->get());
    }

    /**
     * @return Collection|Tickets[]
     */
    public function findExpiredRecurringTickets(): Collection|array
    {
        return Tickets::query()
            ->whereNotNull('due_date')
            ->whereNotNull('parent_id')
            ->where('due_date', '<=', Carbon::now()->startOfDay())
            ->whereIn('status', self::$expiredStatuses)
            ->where('expired', '=', 0)
            ->get();
    }

    /**
     * @return Collection|Tickets[]
     */
    public function findExpiredSingleTickets(): Collection|array
    {
        return Tickets::query()
            ->whereNotNull('due_date')
            ->whereNull('parent_id')
            ->where('type', '=', TicketTypes::SINGLE)
            ->where('due_date', '<=', Carbon::now()->startOfDay())
            ->whereIn('status', self::$expiredStatuses)
            ->where('expired', '=', 0)
            ->get();
    }

    public function search(string $term, int $page): array
    {
        $query = Tickets::query()
            ->select(
                [
                    'tickets.id',
                    DB::raw('tickets.title AS text'),
                ]
            )->where(function (Builder $builder) use ($term) {
                if (!empty($term)) {
                    $builder
                        ->orWhere('tickets.title', 'like', '%' . $term . '%');
                }
            });

        return selectList($query, $page);
    }

    public function findByIds(array $ids)
    {
        return Tickets::whereIn('id', $ids)->get();
    }

    public function filterMigratableTickets($employee, ?string $dueDate = null, ?array $statuses = null)
    {
        $query = $employee->assignedTo()->select('tickets.*');

        if (!empty($dueDate)) {
            $query->where('tickets.due_date', '<=', Carbon::parse($dueDate)->utc());
        }

        if (!empty($statuses)) {
            $query->whereIn('tickets.status', $statuses);
        }

        return $query->get();
    }

    public function syncStatusDates(int $ticketId): void
    {
        $ticket = $this->find($ticketId);

        if ($ticket->isClosed()) {
            $ticket->setClosedAt(now());

            if ($ticket->getResolvedAt() === null) {
                $ticket->setResolvedAt(now());
            }
        } elseif ($ticket->isResolved()) {
            $ticket->setResolvedAt(now());
        } elseif ($ticket->isReopened()) {
            $ticket->setReopenedAt(now());
        } elseif ($ticket->isSolving()) {
            $ticket->setClosedAt(null);
            $ticket->setResolvedAt(null);
        }

        $ticket->save();
    }

    public function getClosestTicketId(?int $ticketId = null, Carbon $activeDueDate): ?int
    {
        $closestTicket = Tickets::query()
            ->where('parent_id', $ticketId)
            ->where('due_date', '>', $activeDueDate)
            ->orderBy('due_date', 'asc')
            ->first();

        return $closestTicket?->getId();
    }

    /**
     * @return Tickets[]|Collection|array
     */
    public function getParentRecurringTickets(): Collection|array
    {
        return Tickets::query()
            ->where('status', '!=', TicketStatuses::CLOSED)
            ->whereNull('parent_id')
            ->where('type', '=', TicketTypes::RECURRING)
            ->where('deleted_at', '=', null)
            ->get();
    }

    public function applyRoleFilters(Builder $builder): Builder
    {
        /** @var EmployeesRepository $employeeRepository */
        $employeeRepository = app(EmployeesRepository::class);
        $employee = $employeeRepository->findByAuthUser();

        if (auth()->user()->hasRole('superadmin')) {
            return $builder;
        }

        if ($employee instanceof Employees) {
            $builder->where(function (Builder $query) use ($employee) {
                $query
                    ->where('ticket_has_assignees.employee_id', $employee->getId()) // Assignee
                    ->orWhere('tickets.supervisor_id', $employee->getId()) // Supervisor
                    ->orWhere('tickets.created_by', $employee->user->getId()); // Creator
            });

            return $builder;
        }

        return $builder->where('tickets.id', '=', 0);
    }
}

