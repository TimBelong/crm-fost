<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Enums\EmployeeRoles;
use App\Filters\EmployeesFilters;
use App\Models\Employees;
use Auth;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class EmployeesDataTable extends BaseDataTable
{
    protected ?bool $withoutResidencePermit = false;

    public function __construct(
        private readonly EmployeesFilters $filters,
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        $employeeType = $this->attributes['employeeType'] ?? null;

        $dataTable = (new EloquentDataTable(Employees::filter($query, $this->filters)))
            ->rawColumns(
                [
                    'id',
                    'first_name',
                    'last_name',
                    'position',
                    'pin',
                    'email',
                    'phone',
                    'action',
                ]
            );

        if ($employeeType === EmployeeRoles::SUBSUPPLIER) {
            $dataTable->editColumn('suppliers', function (Employees $employee) {
                return $employee->suppliers->pluck('company_name')->join(', ');
            });
        } else {
            $dataTable->editColumn('companies', function (Employees $employee) {
                return $employee->companies->pluck('name')->join(', ');
            });
        }

        $dataTable->editColumn('created_at', function (Employees $employee) {
            return $employee->created_at?->format('d.m.Y H:i');
        })
            ->addColumn('action', function (Employees $employee) {
                return view('pages/employees.columns._actions', compact('employee'));
            })
            ->setRowId('id');

        return $dataTable;
    }

    public function query(Employees $model): QueryBuilder
    {
        $query = $model->newQuery();

        $employeeType = $this->attributes['employeeType'] ?? null;

        if ($this->withoutResidencePermit) {
            $query->where(function($query) {
                $query->where('residence_permit', 0)
                    ->orWhereNull('residence_permit');
            });
        }

        if ($employeeType === EmployeeRoles::SUBSUPPLIER) {
            return $query->whereHas('suppliers');
        } else {
            return $query->whereHas('companies', function (Builder $query) {
                $query->where('companies.id', Auth::user()->activeCompany->getId());
            });
        }

    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('employees-table')
            ->columns($this->getColumns())
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(0)
            ->drawCallback(dtDrawScripts('views/pages/employees/columns/_draw-scripts.js'));
    }

    public function getColumns(): array
    {
        $employeeType = $this->attributes['employeeType'] ?? null;

        $columns = [
            Column::make('id'),
        ];

        if ($employeeType === EmployeeRoles::SUBSUPPLIER) {
            $columns[] = Column::make('suppliers')->name('suppliers')->title(__('Suppliers'));
        } else {
            $columns[] = Column::make('companies')->name('companies')->title(__('Companies'));
        }

        $columns = array_merge($columns, [
            Column::make('first_name')->name('first_name')->title(__('First Name')),
            Column::make('last_name')->name('last_name')->title(__('Last Name')),
            Column::make('position')->name('position')->title(__('Position')),
            Column::make('email')->name('email')->title(__('Email')),
            Column::make('pin')->name('pin')->title(__('Pin')),
            Column::make('phone')->name('type')->title(__('Phone')),
            Column::make('created_at')->title(__('Created Date'))->addClass('text-nowrap'),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60),
        ]);

        return $columns;
    }

    protected function filename(): string
    {
        return 'Employees_' . date('YmdHis');
    }

    public function withoutResidencePermit($value = true)
    {

        $this->withoutResidencePermit = $value;

        return $this;
    }
}
