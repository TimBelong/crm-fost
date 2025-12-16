<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Enums\TicketStatuses;
use App\Enums\TicketTypes;
use App\Filters\TicketsFilters;
use App\Helpers\BoolBadge;
use App\Helpers\Html\TicketBadge;
use App\Helpers\Html\TicketPrioritiesBadge;
use App\Helpers\Html\TicketTypesBadge;
use App\Models\Departments;
use App\Models\Employees;
use App\Models\Tickets;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Arr;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class TicketsDataTable extends BaseDataTable
{
    public function __construct(
        private readonly TicketsFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Tickets::filter($query, $this->filters)))
            ->rawColumns(['id'])
            ->addColumn('title', function (Tickets $ticket) {
                return TicketBadge::renderTicketLink($ticket);
            })
            ->editColumn('department_id', function (Tickets $ticket) {
                return $ticket->departments()->get()->map(function (Departments $department) {
                    return $department->getName();
                })->implode(', ');
            })
            ->editColumn('assigned_to', function (Tickets $ticket) {
                return $ticket->assignedTo()->get()->map(function (Employees $employee) {
                    return $employee->getFirstName() . ' ' . $employee->getLastName();
                })->implode(', ');
            })
            ->editColumn('type', function (Tickets $ticket) {
                return TicketTypesBadge::render($ticket->getType());
            })
            ->editColumn('status', function (Tickets $ticket) {
                return view('pages/tickets.columns._status_select', [
                    'ticket' => $ticket,
                ]);
            })
            ->editColumn('expired', function (Tickets $ticket) {
                return BoolBadge::reverse($ticket->getExpired());
            })
            ->editColumn('priority', function (Tickets $ticket) {
                return TicketPrioritiesBadge::render($ticket->getPriority());
            })
            ->editColumn('created_by', function (Tickets $ticket) {
                return $ticket->creator?->employee?->getFullName() ?? '';
            })
            ->editColumn('due_date', function (Tickets $ticket) {
                return $ticket->due_date ? $ticket->getDueDate()?->tz(config('app.timezone_display'))->format(
                    'd.m.Y H:i'
                ) : '';
            })
            ->editColumn('created_at', function (Tickets $ticket) {
                return $ticket->created_at?->tz(config('app.timezone_display'))->format('d.m.Y H:i');
            })
            ->addColumn('action', function (Tickets $ticket) {
                return view('pages/tickets.columns._actions', compact('ticket'));
            })
            ->setRowId('id')
            ->setRowClass(function (Tickets $ticket) {
                return ($ticket->getExpired() && $ticket->isSolving()) ? 'expired_ticket-row' : '';
            })
            ->orderColumn('assigned_to', function (QueryBuilder $query, $order) {
                $query->orderBy('assignees.last_name', $order);
            });
    }

    public function query(Tickets $model): QueryBuilder
    {
        $query = $model->newQuery();

        if (Arr::get($this->attributes, 'ticketStatus') === TicketStatuses::CLOSED) {
            $query->where('tickets.status', '=', TicketStatuses::CLOSED);
        } else {
            $query->where('tickets.status', '!=', TicketStatuses::CLOSED);
        }

        $query->where('tickets.type', TicketTypes::SINGLE);

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('tickets-table')
            ->columns($this->getColumns())
            ->pageLength(50)
            ->orderBy(4, 'asc')
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->drawCallback(dtDrawScripts('views/pages/tickets/columns/_draw-scripts.js'));
    }

    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('title')->name('title')->title(__('Subject')),
            Column::make('assigned_to')->title(__('Assignees')),
            Column::make('created_by')
                ->title(__('Created By'))
                ->addClass('text-nowrap')
                ->orderable(false),
            Column::make('due_date')->title(__('Due date'))->addClass('text-nowrap'),
            Column::make('status')->title(__('Status'))->addClass('text-nowrap')->addClass('select-column'),
            Column::make('department_id')->title(__('Department'))->addClass('text-nowrap'),
            Column::make('created_at')->title(__('Created Date'))->addClass('text-nowrap'),
            Column::make('priority')->title(__('Priority'))->addClass('text-nowrap'),
            Column::make('expired')->title(__('Expired'))->addClass('text-nowrap'),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'Tickets_' . date('YmdHis');
    }
}
