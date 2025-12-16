<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\MaterialsFilters;
use App\Models\Materials;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MaterialsDataTable extends DataTable
{
    public function __construct(
        private readonly MaterialsFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Materials::filter($query, $this->filters)))
            ->editColumn('id', function (Materials $material) {
                return $material->getId();
            })
            ->editColumn('name', function (Materials $material) {
                return $material->getName();
            })
            ->editColumn('package_size', function (Materials $material) {
                return $material->getPackageSize();
            })
            ->editColumn('package_price', function (Materials $material) {
                return $material->getPackagePrice();
            })
            ->editColumn('package_absolut_size', function (Materials $material) {
                return $material->getPackageAbsolutSize();
            })
            ->editColumn('package_absolut_price', function (Materials $material) {
                return $material->getPackageAbsolutPrice();
            })
            ->addColumn('action', function (Materials $material) {
                return view('pages/materials.columns._actions', compact('material'));
            })
            ->setRowId('id');
    }

    public function query(Materials $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('materials-table')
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
            ->orderBy(1, 'asc')
            ->drawCallback(
                'function() {' . file_get_contents(
                    resource_path('views/pages/materials/columns/_draw-scripts.js')
                )
                . '}'
            );
    }

    public function getColumns(): array
    {
        return [
            Column::make('id')->name('id')->title(__('ID')),
            Column::make('name')->name('name')->title(__('Name')),
            Column::make('package_size')->name('package_size')->title(__('Package size')),
            Column::make('package_price')->name('package_price')->title(__('Package price')),
            Column::make('package_absolut_size')->name('package_absolut_size')->title(__('Package absolute size')),
            Column::make('package_absolut_price')->name('package_absolut_price')->title(__('Package absolute price')),

            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'Materials_' . date('YmdHis');
    }
}
