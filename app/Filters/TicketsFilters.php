<?php

declare(strict_types=1);

namespace App\Filters;

use App\Enums\TicketStatuses;
use App\Models\Employees;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use Illuminate\Database\Eloquent\Builder;

class TicketsFilters extends QueryFilters
{
    public function apply(Builder $builder): Builder
    {
        $builder = parent::apply($builder);

        $builder->with(['departments', 'assignedTo', 'attachments', 'comments'])
            ->select(
                [
                    'tickets.id',
                    'tickets.parent_id',
                    'tickets.title',
                    'tickets.due_date',
                    'tickets.status',
                    'tickets.type',
                    'tickets.created_at',
                    'tickets.priority',
                    'assignees.first_name',
                    'assignees.last_name',
                    'departments.name',
                    'tickets.expired',
                    'tickets.supervisor_id',
                    'tickets.created_by',
                ]
            )
            ->distinct() // Prevent duplications
            ->leftJoin('ticket_has_assignees', 'tickets.id', '=', 'ticket_has_assignees.ticket_id') // Join assignees
            ->leftJoin(
                'employees as assignees',
                'ticket_has_assignees.employee_id',
                '=',
                'assignees.id'
            ) // Alias for employees
            ->leftJoin(
                'ticket_has_departments',
                'tickets.id',
                '=',
                'ticket_has_departments.ticket_id'
            ) // Join departments
            ->leftJoin('departments', 'ticket_has_departments.department_id', '=', 'departments.id') // Join departments
            ->leftJoin('users as creators', 'tickets.created_by', '=', 'creators.id') // Join creators
            ->leftJoin('employees as supervisors', 'tickets.supervisor_id', '=', 'supervisors.id') // Join supervisors
            ->with(
                [
                    'creator', // Eager load creator
                    'supervisor', // Eager load supervisor
                    'departments', // Eager load departments
                    'assignedTo', // Eager load assigned employees
                ]
            )
            ->groupBy('tickets.id');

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
