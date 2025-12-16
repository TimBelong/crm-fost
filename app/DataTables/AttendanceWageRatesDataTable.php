<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\AttendanceWageRatesFilter;
use App\Models\AttendanceWageRates;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;
use App\Enums\AttendanceWageRatesTypes;

class AttendanceWageRatesDataTable extends DataTable
{
    public function __construct(
        private readonly AttendanceWageRatesFilter $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(AttendanceWageRates::filter($query->with('visitType'), $this->filters)))
            ->editColumn('id', function (AttendanceWageRates $rate) {
                return $rate->getId();
            })
            ->editColumn('type', function (AttendanceWageRates $rate) {
                return AttendanceWageRatesTypes::getLabel($rate->getType());
            })
            ->editColumn('visit_type_label', function (AttendanceWageRates $rate) {
                return $rate->visitType->getTitle();
            })
            ->editColumn('amount', function (AttendanceWageRates $rate) {
                return number_format($rate->getAmount(), 0) . ' ' . AttendanceWageRatesTypes::getSuffix($rate->getType());
            })
            ->editColumn('is_active', function (AttendanceWageRates $rate) {
                return $rate->isActive() ? 
                    '<span class="badge badge-light-success">' . __('Yes') . '</span>' : 
                    '<span class="badge badge-light-secondary">' . __('No') . '</span>';
            })
            ->addColumn('action', function (AttendanceWageRates $rate) {
                return view('pages/attendance-wage-rates.columns._actions', compact('rate'));
            })
            ->rawColumns(['is_active'])
            ->setRowId('id');
    }

    public function query(AttendanceWageRates $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('attendance-wage-rates-table')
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
            Column::make('id')->name('id')->title(__('ID'))->width(60),
            Column::make('visit_type_label')->name('visit_types.title')->title(__('Visit Type'))->width(300),
            Column::make('type')->name('type')->title(__('Type'))->width(120),
            Column::make('amount')->name('amount')->title(__('Amount'))->width(120),
            Column::make('is_active')->name('is_active')->title(__('Active'))->width(100),
            Column::computed('action')->title(__('Actions'))
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(100),
        ];
    }

    protected function filename(): string
    {
        return 'AttendanceWageRates_' . date('YmdHis');
    }
}

