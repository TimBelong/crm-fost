<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\VisitsScheduleFilters;
use App\Models\VisitsSchedule;
use Auth;
use Carbon\Carbon;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class VisitsScheduleDataTable extends BaseDataTable
{
    public function __construct(
        private readonly VisitsScheduleFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(VisitsSchedule::filter($query, $this->filters)))
            ->editColumn('client_branch_id', function (VisitsSchedule $visitsSchedule) {
                return $visitsSchedule->clientBranch?->getLabel();
            })
            ->editColumn('date', function (VisitsSchedule $client) {
                return Carbon::make($client->date)->format('d.m.Y');
            })
            ->editColumn('created_at', function (VisitsSchedule $client) {
                return $client->created_at->format('d.m.Y H:i');
            })
            ->addColumn('status', function (VisitsSchedule $visitsSchedule) {
                return $visitsSchedule->car->status ?? 'No status';
            })
            ->addColumn('orders', function (VisitsSchedule $visitsSchedule) {
                return $visitsSchedule->activeOrdersWithParent()->pluck('order_number')->join(', ');
            })
            ->addColumn('action', function (VisitsSchedule $visitsSchedule) {
                return view('pages/visits-schedule.columns._actions', compact('visitsSchedule'));
            })
            ->setRowId('id');
    }

    public function query(VisitsSchedule $model): QueryBuilder
    {
        return $model->newQuery()->whereHas('company', function (Builder $query) {
            $query->where('company_id', Auth::user()->activeCompany->getId());
        });

//        $query = $model->newQuery()->whereHas('company', function (Builder $query) {
//            $query->where('company_id', Auth::user()->activeCompany->getId());
//        })
//            ->select(
//                [
//                    'client_branches.id',
//                    'client_branches.client_id',
//                    'client_branches.name',
//                    'client_branches.city',
//                    'client_branches.address',
//                ]
//            )
//            ->leftJoin('visits_schedule', 'client_branches.id', '=', 'visits_schedule.client_branch_id')
//            ->where('visits_schedule.date', '>=', Carbon::now())
//            ->whereNotNull('visits_schedule.date')
//            ->groupBy(
//                [
//                    'client_branches.id',
//                    'client_branches.client_id',
//                    'client_branches.name',
//                    'client_branches.city',
//                    'client_branches.address',
//                ]
//            );
//
//        return $query;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('visits-schedule-table')
            ->columns($this->getColumns())
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->fixedColumns(
                [
                    'left' => 2,
                ]
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(2, 'desc')
            ->drawCallback(
                'function() {' . file_get_contents(
                    resource_path('views/pages/visits-schedule/columns/_draw-scripts.js')
                )
                . '}'
            );
    }

    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('client_branch_id')
                ->addClass('d-flex align-items-center')
                ->name('client_branch_id')
                ->title(__('Branch')),
            Column::make('date')->name('date')->title(__('Date')),
            Column::make('orders')
                ->name('orders')
                ->title(__('Orders'))
                ->orderable(false)
                ->searchable(false),
            Column::make('status')->title(__('Car Status')),
            Column::make('created_at')->title(__('Created Date'))->addClass('text-nowrap'),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'VisitsSchedule_' . date('YmdHis');
    }
}
