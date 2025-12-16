<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\SuppliersFilters;
use App\Models\Suppliers;
use Auth;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class SuppliersDataTable extends BaseDataTable
{
    public function __construct(
        private readonly SuppliersFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Suppliers::filter($query, $this->filters)))
            ->rawColumns(
                [
                    'id',
                    'company_name',
                    'contact_person',
                    'phone',
                    'email',
                    'activity',
                    'employees',
                    'action',
                ]
            )
            ->editColumn('company', function (Suppliers $supplier) {
                return $supplier->company?->getName() ?? '-';
            })
            ->addColumn('action', function (Suppliers $supplier) {
                return view('pages/suppliers.columns._actions', compact('supplier'));
            })
            ->setRowId('id');
    }

    public function query(Suppliers $model): QueryBuilder
    {
        return $model->newQuery()->whereHas('company', function (Builder $query) {
            $query->where('company_id', Auth::user()->activeCompany->getId());
        });
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('suppliers-table')
            ->columns($this->getColumns())
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(0)
            ->drawCallback(dtDrawScripts('views/pages/suppliers/columns/_draw-scripts.js'));
    }

    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('company')->name('company')->title(__('Company')),
            Column::make('company_name')->name('company_name')->title(__('Supplier Name')),
            Column::make('contact_person')->name('contact_person')->title(__('Contact Person')),
            Column::make('phone')->name('phone')->title(__('Phone')),
            Column::make('email')->name('email')->title(__('Email')),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'Suppliers_' . date('YmdHis');
    }
}
