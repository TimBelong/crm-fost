<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\ServicesFilters;
use App\Models\Services;
use Auth;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ServicesDataTable extends BaseDataTable
{
    public function __construct(private readonly ServicesFilters $filters)
    {
        parent::__construct();
    }

    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Services::filter($query, $this->filters)))
            ->rawColumns(['name'])
            ->editColumn('created_at', function (Services $building) {
                return $building->created_at->format('d.m.Y H:i');
            })
            ->addColumn('action', function (Services $service) {
                return view('pages/services.columns._actions', compact('service'));
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Services $model): QueryBuilder
    {
        return $model->newQuery()->whereHas('company', function (Builder $query) {
            $query->where('company_id', Auth::user()->activeCompany->getId());
        });
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('services-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(2, 'asc')
            ->drawCallback(
                "function() {" . file_get_contents(resource_path('views/pages/services/columns/_draw-scripts.js'))
                . "}"
            );
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('name')->addClass('d-flex align-items-center')->name('name')->title(__('Name')),
            Column::make('created_at')->title(__('Created Date'))->addClass('text-nowrap'),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Services_' . date('YmdHis');
    }
}
