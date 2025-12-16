<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\InvoicesFilters;
use App\Models\Invoices;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class InvoicesDataTable extends DataTable
{
    public function __construct(
        private readonly InvoicesFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Invoices::filter($query, $this->filters)))
            ->editColumn('id', function (Invoices $invoice) {
                return $invoice->getId();
            })
            ->editColumn('branch', function (Invoices $invoice) {
                return $invoice->branch?->getLabel();
            })
            ->addColumn('action', function (Invoices $invoice) {
                return view('pages/invoices.columns._actions', compact('invoice'));
            })
            ->setRowId('id');
    }

    public function query(Invoices $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('invoices-table')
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
                    resource_path('views/pages/invoices/columns/_draw-scripts.js')
                )
                . '}'
            );
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->name('id')->title(__('ID')),
            Column::make('branch')->name('branch')->title(__('Branch')),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'Invoices_' . date('YmdHis');
    }
}
