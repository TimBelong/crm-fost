<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Filters\ClientBranchesFilters;
use App\Models\ClientBranches;
use App\Repositories\ClientBranchesRepository;
use Illuminate\Contracts\Database\Query\Builder;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;

class ClientBranchesDataTable extends BaseDataTable
{
    protected ?bool $withoutCoordinates = false;

    public function __construct(private readonly ClientBranchesFilters $filters)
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
        $dataTable = new EloquentDataTable(ClientBranches::filter($query, $this->filters));

        $dataTable->orderColumn('client', function ($query, $direction) {
            $query->leftJoin('clients', 'client_branches.client_id', '=', 'clients.id')
                ->select('client_branches.*')
                ->orderBy('clients.name', $direction);
        });

        $dataTable->orderColumn('transportation_rate', function ($query, $direction) {
            $query->leftJoin('transportation', 'client_branches.transportation_id', '=', 'transportation.id')
                ->select('client_branches.*')
                ->orderBy('transportation.amount', $direction);
        });

        return $dataTable
            ->rawColumns(
                ['id', 'number', 'run', 'lc', 'gln', 'phone', 'mobile', 'contact_person', 'email', 'created_at']
            )
            ->editColumn('client', function (ClientBranches $branch) {
                return $branch->client ? $branch->client->getName() : '';
            })
            ->editColumn('address', function (ClientBranches $branch) {
                return $branch->getCity() . ', ' . $branch->getAddress() . ', ' . $branch->getZip();
            })
            ->editColumn('transportation_rate', function (ClientBranches $branch) {
                return $branch->transportation?->getLabel();
            })
            ->editColumn('latitude', function (ClientBranches $branch) {
                return $branch->getLatitude();
            })
            ->editColumn('longitude', function (ClientBranches $branch) {
                return $branch->getLongitude();
            })
            ->editColumn('created_at', function (ClientBranches $branch) {
                return $branch->created_at?->tz(config('app.timezone_display'))->format('d.m.Y H:i');
            })
            ->addColumn('action', function (ClientBranches $branch) {
                return view('pages/clients/branches.columns._actions', compact('branch'));
            })
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(ClientBranches $model): QueryBuilder
    {
        $query = $model->newQuery()
            ->with(['transportation'])
            ->whereHas('company', function (Builder $query) {
                $query->where('companies.id', Auth::user()->activeCompany->getId());
            });

        if ($this->client) {
            $query->whereHas('client', function (Builder $query) {
                $query->where('clients.id', $this->client->getId());
            });
        }

        if ($this->withoutCoordinates) {
            /* @var ClientBranchesRepository $repository */
            $repository = app(ClientBranchesRepository::class);
            $repository->findBranchesWithoutCoordinates($query);
        }

        return $query;
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('client-branches-table')
            ->columns($this->getColumns())
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-5 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(0)
            ->drawCallback(dtDrawScripts('views/pages/clients/branches/columns/_draw-scripts.js'))
            ->buttons(
                [
                    Button::make('excel'),
                    Button::make('csv'),
                    Button::make('reload'),
                ]
            );
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->name('id')->title(('ID')),
            Column::make('number')->name('number')->title(__('Number')),
            Column::make('client')->searchable(false)->name('client')->title(__('Client')),
            Column::make('address')->title(__('Address')),
            Column::make('transportation_rate')->name('transportation_rate')->title(__('Transportation Rate')),
            Column::make('run')->title(__('RUN')),
            Column::make('lc')->title(__('LC')),
            Column::make('gln')->title(__('GLN')),
            Column::make('phone')->title(__('Phone')),
            Column::make('mobile')->title(__('Mobile')),
            Column::make('contact_person')->title(__('Contact Person')),
            Column::make('email')->title(__('Email')),
            Column::make('latitude')->title(__('Latitude')),
            Column::make('longitude')->title(__('Longitude')),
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
        return 'ClientBranches_' . date('YmdHis');
    }

    /**
     * Find branches without coordinates.
     */
    public function withoutCoordinates($value = true)
    {
        $this->withoutCoordinates = $value;

        return $this;
    }
}