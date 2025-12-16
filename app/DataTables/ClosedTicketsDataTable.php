<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Enums\TicketStatuses;
use App\Enums\TicketTypes;
use App\Models\Tickets;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Column;

class ClosedTicketsDataTable extends TicketsDataTable
{
    public function query(Tickets $model): QueryBuilder
    {
        $query = $model->newQuery();
        $query->where('tickets.status', TicketStatuses::CLOSED)
            ->where(function ($q) {
                $q->where('tickets.type', 'single')
                    ->orWhere(function ($q2) {
                        $q2->where('tickets.type', 'recurring')
                            ->where(function ($q3) {
                                $q3->where(function ($q4) {
                                    // Вывести только родителя, если он закрыт
                                    $q4->whereNull('tickets.parent_id');
                                })->orWhere(function ($q4) {
                                    // Потомок выводится ТОЛЬКО если родитель не закрыт
                                    $q4->whereNotNull('tickets.parent_id')
                                        ->whereDoesntHave('parent', function ($q5) {
                                            $q5->where('tickets.status', TicketStatuses::CLOSED);
                                        });
                                });
                            });
                    });
            });

        return $query;
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $dataTable = parent::dataTable($query);

        $dataTable->editColumn('type', function (Tickets $ticket) {
            return TicketTypes::getLabel($ticket->type);
        });

        return $dataTable;
    }

    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('type')->title(__('Type'))->addClass('text-nowrap')->addClass('select-column'),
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
}
