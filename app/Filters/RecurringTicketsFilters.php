<?php

declare(strict_types=1);

namespace App\Filters;

use App\Enums\TicketStatuses;
use App\Enums\TicketTypes;
use App\Models\Employees;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class RecurringTicketsFilters extends QueryFilters
{
    public function apply(Builder $builder): Builder
    {
        DB::statement('SET SESSION group_concat_max_len = 1000000');
        $builder = parent::apply($builder);

        // Подзапрос: по одному активному тикету на каждый шаблон (по parent_id)
        $sub = DB::table('tickets as t1')
            ->selectRaw('MIN(t1.id) as id')
            ->where('t1.type', TicketTypes::RECURRING)
            ->whereNotNull('t1.parent_id')
            ->where('t1.expired', 0)
            ->where('t1.status', '!=', TicketStatuses::CLOSED)
            ->whereNull('t1.deleted_at')
            ->whereExists(function ($q) {
                $q->from('tickets as parents')
                    ->selectRaw('1')
                    ->whereColumn('parents.id', 't1.parent_id')
                    ->whereNull('parents.deleted_at');
            })
            ->groupBy('t1.parent_id');

        $builder->joinSub($sub, 'sub', function ($join) {
            $join->on('tickets.id', '=', 'sub.id');
        })
            ->leftJoin('ticket_has_assignees', 'tickets.id', '=', 'ticket_has_assignees.ticket_id')
            ->leftJoin('employees as assignees', 'ticket_has_assignees.employee_id', '=', 'assignees.id')
            ->leftJoin('ticket_has_departments', 'tickets.id', '=', 'ticket_has_departments.ticket_id')
            ->leftJoin('departments', 'ticket_has_departments.department_id', '=', 'departments.id')
            ->leftJoin('users as creators', 'tickets.created_by', '=', 'creators.id')
            ->leftJoin('employees as supervisors', 'tickets.supervisor_id', '=', 'supervisors.id')
            ->with([
                       'creator',
                       'supervisor',
                       'departments',
                       'assignedTo',
                       'attachments',
                       'comments',
                   ])
            ->select([
                         'tickets.id',
                         'tickets.parent_id',
                         'tickets.title',
                         'tickets.due_date',
                         'tickets.status',
                         'tickets.type',
                         'tickets.created_at',
                         'tickets.priority',
                         'tickets.expired',
                         'tickets.supervisor_id',
                         'tickets.created_by',
                         DB::raw('(
                SELECT COUNT(*) FROM tickets AS t2
                WHERE t2.parent_id = tickets.parent_id
                    AND t2.expired = 1
                    AND t2.deleted_at IS NULL
            ) as expired_siblings_count'),
                         DB::raw('(
                SELECT GROUP_CONCAT(t3.id ORDER BY t3.id)
                FROM tickets AS t3
                WHERE t3.parent_id = tickets.parent_id
                    AND t3.expired = 1
                    AND t3.status IN ("' . TicketStatuses::OPEN . '", "' . TicketStatuses::IN_PROGRESS . '", "' . TicketStatuses::REOPENED . '")
                    AND t3.deleted_at IS NULL
            ) as expired_ticket_ids'),
                         DB::raw('GROUP_CONCAT(DISTINCT CONCAT_WS(" ", assignees.first_name, assignees.last_name)) as assignee_names'),
                         DB::raw('GROUP_CONCAT(DISTINCT departments.name) as department_names'),
                     ])
            ->groupBy([
                          'tickets.id',
                          'tickets.parent_id',
                          'tickets.title',
                          'tickets.due_date',
                          'tickets.status',
                          'tickets.type',
                          'tickets.created_at',
                          'tickets.priority',
                          'tickets.expired',
                          'tickets.supervisor_id',
                          'tickets.created_by'
                      ]);

        /** @var TicketsRepository $ticketsRepository */
        $ticketsRepository = app(TicketsRepository::class);

        return $ticketsRepository->applyRoleFilters($builder);
    }

    public function departmentId(?string $departmentId): Builder
    {
        if (!empty($departmentId)) {
            return $this->builder->whereHas('departments', function (Builder $query) use ($departmentId) {
                $query->where('departments.id', $departmentId);
            });
        }

        return $this->builder;
    }

    public function status(?string $status): Builder
    {
        if (!empty($status)) {
            if (TicketStatuses::EXPIRED === $status) {
                return $this->builder
                    ->where('expired', true)
                    ->whereIn('status', [
                        TicketStatuses::OPEN,
                        TicketStatuses::IN_PROGRESS,
                        TicketStatuses::REOPENED,
                    ]);
            } else {
                $this->builder->where('status', $status);
            }
        }

        return $this->builder;
    }

    public function title(?string $title): Builder
    {
        if (!empty($title)) {
            return $this->builder->where('title', 'like', '%' . $title . '%');
        }

        return $this->builder;
    }

    public function createdById(?string $createdById): Builder
    {
        if (!empty($createdById)) {
            $employeeRepository = app(EmployeesRepository::class);
            $employee = $employeeRepository->find($createdById);

            if ($employee instanceof Employees) {
                return $this->builder->where('created_by', $employee->user->getId());
            }

            return $this->builder;
        }

        return $this->builder;
    }

    public function priority(?string $priority): Builder
    {
        if (!empty($priority)) {
            return $this->builder->where('priority', $priority);
        }

        return $this->builder;
    }

    public function assigneeId(?string $assigneeId): Builder
    {
        if (!empty($assigneeId)) {
            return $this->builder->whereHas('assignedTo', function (Builder $query) use ($assigneeId) {
                $query->where('ticket_has_assignees.employee_id', $assigneeId);
            });
        }

        return $this->builder;
    }

    public function dueDateRange(?string $dateRange): Builder
    {
        if (empty($dateRange)) {
            return $this->builder;
        }

        [$dateFrom, $dateTo] = $this->splitRange($dateRange);

        return $this->builder->where(function (Builder $query) use ($dateFrom, $dateTo) {
            $query->whereBetween('tickets.due_date', [$dateFrom, $dateTo]);
        });
    }

    public function createdAtDateRange(?string $dateRange = null)
    {
        if (empty($dateRange)) {
            return $this->builder;
        }

        [$dateFrom, $dateTo] = $this->splitRange($dateRange);

        return $this->builder->where(function (Builder $query) use ($dateFrom, $dateTo) {
            $query->whereBetween('tickets.created_at', [$dateFrom, $dateTo]);
        });
    }
}
