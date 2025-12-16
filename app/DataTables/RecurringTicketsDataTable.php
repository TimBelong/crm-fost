<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Enums\TicketStatuses;
use App\Filters\RecurringTicketsFilters;
use App\Helpers\Html\RecurringTicketBadge;
use App\Helpers\Html\TicketBadge;
use App\Models\Employees;
use App\Models\Tickets;
use App\Repositories\TicketsRepository;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Arr;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class RecurringTicketsDataTable extends BaseDataTable
{
    public function __construct(
        private readonly RecurringTicketsFilters $filters,
        private readonly TicketsRepository $ticketsRepository
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Tickets::filter($query, $this->filters)))
            ->rawColumns(['id'])
            ->addColumn('parent_id', function (Tickets $ticket) {
                return '<a href="' . route('tickets.show', $ticket->getParentId())
                    . '" class="badge badge-light-warning text-wrap text-start fs-6"><i class="fa fa-link me-2" style="cursor: pointer"></i>'
                    . $ticket->getParentId() . '</a>';
            })
            ->addColumn('title', function (Tickets $ticket) {
                return TicketBadge::renderTicketLink($ticket);
            })
            ->addColumn('expired_ticket_ids', function (Tickets $ticket) {
                if (!empty($ticket->expired_ticket_ids)) {
                    return view('pages/tickets.recurring.columns._expired_tickets', [
                        'ticketIds' => explode(',', $ticket->expired_ticket_ids),
                    ]);
                }

                return $ticket->expired_ticket_ids;
            })
            ->editColumn('assigned_to', function (Tickets $ticket) {
                return $ticket->assignedTo()->get()->map(function (Employees $employee) {
                    return $employee->getFirstName() . ' ' . $employee->getLastName();
                })->implode(', ');
            })
            ->editColumn('created_by', function (Tickets $ticket) {
                return $ticket->creator?->employee?->getFullName() ?? '';
            })
            ->editColumn('status', function (Tickets $ticket) {
                return view('pages/tickets.columns._status_select', [
                    'ticket' => $ticket,
                ]);
            })
            ->editColumn('due_date', function (Tickets $ticket) {
                return $ticket->due_date ? $ticket->getDueDate()?->tz(config('app.timezone_display'))->format(
                    'd.m.Y H:i'
                ) : '';
            })
            ->addColumn('next_ticket', function (Tickets $ticket) {
                $nextTicketId = $this->ticketsRepository->getClosestTicketId(
                    $ticket->getParentId(),
                    $ticket->getDueDate()
                );

                return RecurringTicketBadge::renderNextTicket($nextTicketId);
            })
            ->addColumn('action', function (Tickets $ticket) {
                return view('pages/tickets.recurring.columns._actions', compact('ticket'));
            })
            ->setRowId('id')
            ->setRowClass(function (Tickets $ticket) {
                return !empty($ticket->expired_ticket_ids) ? 'expired_ticket-row' : '';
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

        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('recurring-tickets-table')
            ->columns($this->getColumns())
            ->pageLength(50)
            ->orderBy(3, 'asc')
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>")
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
            Column::make('parent_id')->name('Tiket parent')->title(__('Tiket parent')),
            Column::make('title')->name('title')->title(__('Subject')),
            Column::make('assigned_to')->title(__('Assignees'))->addClass('text-nowrap'),
            Column::make('created_by')
                ->title(__('Created By'))
                ->addClass('text-nowrap')
                ->orderable(false),
            Column::make('due_date')->title(__('Due date'))->addClass('text-nowrap'),
            Column::make('status')->title(__('Status'))->addClass('text-nowrap')->addClass('select-column'),
            Column::computed('next_ticket')
                ->title(__('Next Ticket'))
                ->addClass('text-nowrap')
                ->exportable(false)
                ->printable(false),
            Column::computed('expired_ticket_ids')
                ->title(__('Has Expired'))
                ->addClass('text-nowrap')
                ->exportable(false)
                ->printable(false),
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
