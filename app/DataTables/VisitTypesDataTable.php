<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\VisitTypesFilters;
use App\Models\VisitTypes;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class VisitTypesDataTable extends DataTable
{
    public function __construct(
        private readonly VisitTypesFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(VisitTypes::filter($query, $this->filters)))
            ->editColumn('id', function (VisitTypes $visitType) {
                return $visitType->getId();
            })
            ->editColumn('number', function (VisitTypes $visitType) {
                return $visitType->getNumber();
            })
            ->editColumn('title', function (VisitTypes $visitType) {
                return $visitType->getTitle();
            })
            ->editColumn('is_active', function (VisitTypes $visitType) {
                $badgeClass = $visitType->isActive() ? 'badge-light-success' : 'badge-light-danger';
                $text = $visitType->isActive() ? __('Active') : __('Inactive');
                return "<span class='badge {$badgeClass}'>{$text}</span>";
            })
            ->addColumn('action', function (VisitTypes $visitType) {
                return view('pages.visit-types.columns._actions', compact('visitType'));
            })
            ->rawColumns(['is_active', 'action'])
            ->setRowId('id');
    }

    public function query(VisitTypes $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('visit-types-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>")
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(1, 'asc')
            ->drawCallback(
                "function() {" . file_get_contents(resource_path('views/pages/visit-types/columns/_draw-scripts.js'))
                . "}"
            );
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->title(__('ID'))->width(60),
            Column::make('number')->title(__('Number'))->addClass('text-nowrap'),
            Column::make('title')->title(__('Title')),
            Column::make('is_active')->title(__('Is Active'))->addClass('text-center'),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'VisitTypes_' . date('YmdHis');
    }
}

