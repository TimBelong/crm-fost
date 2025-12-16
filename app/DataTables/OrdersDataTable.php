<?php

declare(strict_types=1);

namespace App\DataTables;

use App\Enums\OrderStatuses;
use App\Enums\OrderTypes;
use App\Enums\OrderWorkStatuses;
use App\Enums\RunTypes;
use App\Filters\OrdersCrmFilters;
use App\Helpers\BoolBadge;
use App\Models\Files;
use App\Models\Orders;
use App\Repositories\OrdersRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Arr;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class OrdersDataTable extends BaseDataTable
{
    protected ?bool $withoutNotificationMail = false;

    public function __construct(
        private readonly OrdersCrmFilters $filters
    ) {
        parent::__construct();
    }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(Orders::filter($query, $this->filters)))
            ->rawColumns(['id', 'status', 'type', 'HMG', 'action',])
            ->editColumn('order_number', function (Orders $order) {
                return view('pages/orders.columns._order-number', [
                    'orderNumber' => $order->getOrderNumber(),
                ]);
            })
            ->editColumn('created_at', function (Orders $order) {
                return $order->created_at?->tz(config('app.timezone_display'))->format('d.m.Y H:i');
            })
            ->editColumn('branch', function (Orders $order) {
                $str = $order->branch?->getLabel();
                $str .= '&nbsp;&nbsp;';
                $str .= '<a class="badge badge-light-primary" href="' . url('/orders/index') . '?client_branch_id='
                    . $order->getClientBranchId() . '">';
                $str .= '<i class="fa fa-link" style="cursor: pointer"></i>&nbsp;' . __(
                        'Orders'
                    );
                $str .= '</a>';

                return $str;
            })
            ->editColumn('type', function (Orders $order) {
                return OrderTypes::getLabel($order->getType());
            })
            ->editColumn('until_date', function (Orders $order) {
                return $order->getUntilDate()?->tz('Europe/Prague')->format('d.m.Y');
            })
            ->editColumn('hmg', function (Orders $order) {
                return $order->getHmg();
            })
            ->editColumn('note', function (Orders $order) {
                return $order->getNote();
            })
            ->editColumn('status', function (Orders $order) {
                return OrderStatuses::getLabel($order->getStatus());
            })
            ->editColumn('has_invoice', function (Orders $order) {
                return view('pages/orders.columns._has_invoice_select', [
                    'order' => $order,
                ]);
            })
            ->editColumn('run', function (Orders $order) {
                return RunTypes::getLabel($order->getRun());
            })
            ->addColumn('files_count', function (Orders $order) {
                $attachments = $order->attachments()->count() > 0;
                $file = $order->file instanceof Files;
                $hasFiles = $attachments || $file;
                $badge = BoolBadge::render($hasFiles);

                return $badge .
                    '<a class="badge badge-light-primary ms-1" href="' . route('orders.files', $order->id) . '">
                        <i class="fa fa-link cursor-pointer"></i>
                    </a>';
            })
            ->addColumn('action', function (Orders $order) {
                return view('pages/orders.columns._actions', compact('order'));
            })
            ->setRowId('id');
    }

    public function query(Orders $model): QueryBuilder
    {
        /** @var OrdersRepository $repository */
        $repository = app(OrdersRepository::class);
        if ($this->withoutNotificationMail) {
            $query = $repository->ordersWithoutClientNotificationEmailQuery();
        } else {
            $query = $model->newQuery();
        }

        $orderType = Arr::get($this->attributes, 'orderType');

        if ($orderType !== 'all' && $orderType !== null) {
            $query->where('orders.type', $orderType);
        }

        return $query;
    }

    public function withoutNotificationMail($value = true)
    {
        $this->withoutNotificationMail = $value;

        return $this;
    }

    public function createdAfter(Carbon $date)
    {
        $this->attributes['created_after'] = $date;

        return $this;
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('orders-table')
            ->columns($this->getColumns())
            ->ajax(dtAjaxData())
            ->language(dtLang())
            ->pageLength(20)
            ->dom('rt' . "<'row'<'col-sm-12 col-md-5'l><'col-sm-12 col-md-7'p>>",)
            ->searching(false)
            ->addTableClass(
                'table align-middle table-row-dashed fs-6 gy-2 dataTable no-footer text-gray-600 fw-semibold'
            )
            ->setTableHeadClass('text-start text-muted fw-bold fs-7 text-uppercase gs-0')
            ->orderBy(0)
            ->fixedColumns(['rightColumns' => 1])
            ->drawCallback(
                "function() {" . file_get_contents(resource_path('views/pages/orders/columns/_draw-scripts.js')) . "}"
            );
    }

    public function getColumns(): array
    {
        return [
            Column::make('created_at')->title(__('Order created at'))->addClass('text-nowrap'),
            Column::make('order_number')->name('order_number')->title(__('Order number')),
            Column::make('run')->title(__('RUN')),
            Column::make('branch')->name('branch')->title(__('Branch')),
            Column::make('type')->name('type')->title(__('Type')),
            Column::make('until_date')->name('until_date')->title(__('Date Until')),
            Column::make('hmg')->title(__('HMG/EXT')),
            Column::make('note')->title(__('Note')),
            Column::make('has_invoice')->name('has_invoice')->title(__('Invoiced')),
            Column::make('files_count')->name('branch')->title(__('Attachments files')),
            Column::make('status')->name('status')
                ->title(__('Order Status')),
            Column::computed('action')
                ->addClass('text-end text-nowrap')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->fixed(true),
        ];
    }

    protected function filename(): string
    {
        return 'Orders_' . date('YmdHis');
    }
}