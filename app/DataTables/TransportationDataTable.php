<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\TransportationFilters;
use App\Models\Transportation;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class TransportationDataTable extends DataTable
{
    public function __construct(
        private readonly TransportationFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Transportation::filter($query, $this->filters)))
            ->editColumn('id', function (Transportation $transportation) {
                return $transportation->getId();
            })
            ->editColumn('name', function (Transportation $transportation) {
                return $transportation->getName();
            })
            ->editColumn('amount', function (Transportation $transportation) {
                return $transportation->getAmount();
            })
            ->addColumn('action', function (Transportation $transportation) {
                return view('pages/transportation.columns._actions', compact('transportation'));
            })
            ->setRowId('id');
    }

    public function query(Transportation $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('transportation-table')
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
            ->orderBy(0, 'desc')
            ->drawCallback(
                'function() {' . file_get_contents(
                    resource_path('views/pages/departments/columns/_draw-scripts.js')
                )
                . '}'
            );
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->name('id')->title(__('ID')),
            Column::make('name')->name('name')->title(__('Name')),
            Column::make('amount')->name('amount')->title(__('Amount')),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'Transportation_' . date('YmdHis');
    }
}