<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\CarsFilters;
use App\Helpers\Html\ModelLinkBadge;
use App\Models\Cars;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CarsDataTable extends BaseDataTable
{
    public function __construct(
        private readonly CarsFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Cars::filter($query, $this->filters)))
            ->editColumn('brand', function (Cars $car) {
                return $car->getBrand();
            })
            ->editColumn('last_control', function (Cars $car) {
                if ($car instanceof Cars) {
                    return ModelLinkBadge::renderLink($car->lastControl()?->getTzDate(), route('cars.checklist', $car));
                }

                return '';
            })
            ->editColumn('number', function (Cars $car) {
                return $car->getNumber();
            })
            ->editColumn('status', function (Cars $car) {
                return $car->getStatus();
            })
            ->addColumn('action', function (Cars $car) {
                return view('pages/cars.columns._actions', compact('car'));
            })
            ->orderColumn('last_control', function ($query, $order) {
                $query->select(['cars.*'])->distinct()->leftJoin('car_controls', 'cars.id', '=', 'car_controls.car_id')
                    ->orderBy('car_controls.created_at', $order);
            })
            ->setRowId('id');
    }

    public function query(Cars $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('cars-table')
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
                    resource_path('views/pages/cars/columns/_draw-scripts.js')
                )
                . '}'
            );
    }

    public function getColumns(): array
    {
        return [
            Column::make('brand')->name('brand')->title(__('Brand')),
            Column::make('last_control')->name('last_control')->title(__('Last control')),
            Column::make('number')->name('number')->title(__('Plate Number')),
            Column::make('status')->name('status')->title(__('Status')),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'Cars_' . date('YmdHis');
    }
}
