<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\WageRatesFilter;
use App\Models\WageRates;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class WageRatesDataTable extends DataTable
{
    public function __construct(
        private readonly WageRatesFilter $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(WageRates::filter($query->with('rules'), $this->filters)))
            ->editColumn('id', function (WageRates $wageRates) {
                return $wageRates->getId();
            })
            ->editColumn('name', function (WageRates $wageRates) {
                return $wageRates->getName();
            })
            ->editColumn('amount', function (WageRates $wageRates) {
                return number_format($wageRates->getAmount(), 0) . ' CZK/h';
            })
            ->editColumn('rules_count', function (WageRates $wageRates) {
                return $wageRates->rules->count();
            })
            ->editColumn('rules_summary', function (WageRates $wageRates) {
                if ($wageRates->rules->isEmpty()) {
                    return '<span class="badge badge-light-warning">' . __('No rules') . '</span>';
                }
                
                $summaries = [];
                foreach ($wageRates->rules as $rule) {
                    $summary = [];
                    
                    if ($rule->time_start && $rule->time_end) {
                        $summary[] = $rule->time_start . '-' . $rule->time_end;
                    }
                    
                    if ($rule->days_mask) {
                        $weekdays = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                        $selectedDays = [];
                        for ($i = 0; $i < 7; $i++) {
                            if (($rule->days_mask & (1 << $i)) !== 0) {
                                $selectedDays[] = $weekdays[$i];
                            }
                        }
                        if (!empty($selectedDays)) {
                            $summary[] = implode(',', $selectedDays);
                        }
                    }
                    
                    $conditions = [];
                    if ($rule->requires_weekend) $conditions[] = __('Weekend');
                    if ($rule->applies_on_holiday) $conditions[] = __('Holiday');
                    if ($rule->requires_emergency) $conditions[] = __('Emergency');
                    if ($rule->hardmatch) $conditions[] = __('Hard');
                    
                    if (!empty($conditions)) {
                        $summary[] = implode('+', $conditions);
                    }
                    
                    $summaries[] = implode(' | ', $summary) . ' (P:' . $rule->priority . ')';
                }
                
                return '<div class="text-wrap" style="max-width: 300px;">' . 
                       implode('<br>', array_slice($summaries, 0, 3)) . 
                       (count($summaries) > 3 ? '<br><small class="text-muted">+' . (count($summaries) - 3) . ' more</small>' : '') .
                       '</div>';
            })
            ->editColumn('day_rate_default', function (WageRates $wageRates) {
                return $wageRates->getDayRateDefault() === 1 ? 
                    '<span class="badge badge-light-success">' . __('Yes') . '</span>' : 
                    '<span class="badge badge-light-secondary">' . __('No') . '</span>';
            })
            ->editColumn('night_rate_default', function (WageRates $wageRates) {
                return $wageRates->getNightRateDefault() === 1 ? 
                    '<span class="badge badge-light-success">' . __('Yes') . '</span>' : 
                    '<span class="badge badge-light-secondary">' . __('No') . '</span>';
            })
            ->editColumn('overtime_rate_default', function (WageRates $wageRates) {
                return $wageRates->getOvertimeRateDefault() === 1 ? 
                    '<span class="badge badge-light-success">' . __('Yes') . '</span>' : 
                    '<span class="badge badge-light-secondary">' . __('No') . '</span>';
            })
            ->addColumn('action', function (WageRates $wageRates) {
                return view('pages/wage-rates.columns._actions', compact('wageRates'));
            })
            ->rawColumns(['rules_summary', 'day_rate_default', 'night_rate_default', 'overtime_rate_default'])
            ->setRowId('id');
    }

    public function query(WageRates $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('wage-rates-table')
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
            Column::make('name')->name('name')->title(__('Name'))->width(150),
            Column::make('amount')->name('amount')->title(__('Amount'))->width(100),
            Column::make('rules_count')->name('rules_count')->title(__('Rules'))->width(80)->orderable(false),
            Column::make('rules_summary')->name('rules_summary')->title(__('Rule Summary'))->width(300)->orderable(false),
            Column::make('day_rate_default')->name('day_rate_default')->title(__('Day Default'))->width(100),
            Column::make('night_rate_default')->name('night_rate_default')->title(__('Night Default'))->width(100),
            Column::make('overtime_rate_default')->name('overtime_rate_default')->title(__('Overtime Default'))->width(120),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(100),
        ];
    }

    protected function filename(): string
    {
        return 'WageRates_' . date('YmdHis');
    }
}