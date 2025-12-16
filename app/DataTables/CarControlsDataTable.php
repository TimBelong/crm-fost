<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\CarControlsFilters;
use App\Helpers\Html\ModelLinkBadge;
use App\Models\CarControls;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CarControlsDataTable extends BaseDataTable
{
    private int $carId;
    public function __construct(
        private readonly CarControlsFilters $filters,
    ) {
        parent::__construct();
    }

    public function setCarId(int $carId): self
    {
        $this->carId = $carId;
        return $this;
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(CarControls::filter($query, $this->filters)))
            ->editColumn('id', function (CarControls $control) {
                return $control->getId();
            })
            ->editColumn('car', function (CarControls $control) {
                return ModelLinkBadge::renderLink($control->carLabel(), route('cars.checklist.update', $control));
            })
            ->editColumn('date', function (CarControls $control) {
                if ($control->getDate() === null) {
                    return '';
                }
                return Carbon::parse($control->getDate())?->tz(config('app.timezone_display'))?->format('d.m.Y H:i');
            })
            ->addColumn('action', function (CarControls $control) {
                return view('pages/cars.checklist.columns._actions', compact('control'));
            })
            ->setRowId('id');
    }

    public function query(CarControls $model): QueryBuilder
    {
        return $model->newQuery()->where('car_id', $this->carId);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('cars-checklist-table')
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
            Column::make('id')->name('id')->title(__('ID')),
            Column::make('car')->name('car')->title(__('Car')),
            Column::make('date')->name('date')->title(__('Date')),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ];
    }

    protected function filename(): string
    {
        return 'Checklist_' . date('YmdHis');
    }
}
