<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\ClientsFilters;
use App\Models\Clients;
use Auth;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class ClientsDataTable extends BaseDataTable
{
    public function __construct(
        private readonly ClientsFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Clients::filter($query, $this->filters)))
            ->rawColumns(['name'])
            ->editColumn('created_at', function (Clients $client) {
                return $client->created_at->format('d.m.Y H:i');
            })
            ->addColumn('action', function (Clients $client) {
                return view('pages/clients.columns._actions', compact('client'));
            })
            ->setRowId('id');
    }

    public function query(Clients $model): QueryBuilder
    {
        return $model->newQuery()
            ->whereHas('company', function (Builder $query) {
                $query->where('company_id', Auth::user()->activeCompany->getId());
            });
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('clients-table')
            ->columns($this->getColumns())
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(0, 'desc')
            ->drawCallback("function() {" . file_get_contents(resource_path('views/pages/clients/columns/_draw-scripts.js')) . "}");
    }

    public function getColumns(): array
    {
        return [
            Column::make('id'),
            Column::make('name')->addClass('d-flex align-items-center')->name('name')->title(__('Name')),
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
        return 'Clients_' . date('YmdHis');
    }
}
