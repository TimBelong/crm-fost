<?php

declare(strict_types=1);

namespace App\Livewire\Orders;

use App\Exports\OrdersExport;
use App\Filters\OrdersExportFilters;
use App\Models\ClientBranches;
use App\Repositories\ClientBranchesRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Maatwebsite\Excel\Facades\Excel;

class SearchOrders extends Component
{
    #[Url]
    public ?string $order_type = null;
    #[Url]
    public ?int $client_branch_id = null;
    #[Url]
    public ?string $order_number = null;
    #[Url]
    public ?string $created_at_date_range = null;
    #[Url]
    public ?string $realization_date_range = null;
    #[Url]
    public ?bool $delayed_fault = null;
    #[Url]
    public ?string $run = null;
    #[Url]
    public ?int $has_file = null;
    #[Url]
    public ?string $work_status = null;
    #[Url]
    public ?string $status = null;

    public ?ClientBranches $clientBranch = null;
    protected ?ClientBranchesRepository $clientBranchesRepository = null;

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages/orders.livewire.search-form', [
            'action' => 'search',
        ]);
    }

    public function __construct()
    {
        $this->clientBranchesRepository = app(ClientBranchesRepository::class);
    }

    public function mount(): void
    {
        if (!empty($this->getClientBranchId())) {
            $this->setClientBranch($this->clientBranchesRepository->find($this->getClientBranchId()));
        }
    }

    #[On('order.search.change.client-branch')]
    public function changeClientBranch(?int $clientBranchId): void
    {
        $this->setClientBranchId($clientBranchId);
        $this->setClientBranch($this->clientBranchesRepository->find($clientBranchId));
        $this->skipRender();
    }

    #[On('order.search.change.run')]
    public function changeRun(?string $run): void
    {
        $this->setRun($run);
        $this->skipRender();
    }

    #[On('order.search.change.created-date-range')]
    public function changeDateRange(string $dateRange): void
    {
        $this->setCreatedAtDateRange($dateRange);
        $this->skipRender();
    }

    #[On('order.search.change.realization-date-range')]
    public function changeRealizationDateRange(string $dateRange): void
    {
        $this->setRealizationDateRange($dateRange);
        $this->skipRender();
    }

    #[On('order.search.change.has-file')]
    public function changeHasFile(?int $has_file): void
    {
        $this->has_file = $has_file;
        $this->skipRender();
    }


    #[On('order.search.change.status')]
    public function changeStatus(?string $status): void
    {
        $this->status = $status;
        $this->skipRender();
    }

    #[On('order.search.change.work-status')]
    public function changeWorkStatus(?string $work_status): void
    {
        $this->work_status = $work_status;
        $this->skipRender();
    }

    #[On('order.search.change.order-type')]
    public function changeOrderType(?string $orderType): void
    {
        $this->order_type = $orderType;
        $this->skipRender();
    }

    public function search(): void
    {
        $this->dispatch('order.search', $this->all());
    }

    public function exportExcel()
    {
        $request = request();
        $request->merge($this->all());
        $filename = 'orders_hotline_' . Carbon::now()->tz('Europe/Prague')->format('Y-m-d_H:i:s') . '.xlsx';

        return Excel::download(
            new OrdersExport(new OrdersExportFilters($request), $request, $this->order_type),
            $filename
        );
    }

    public function resetForm(): void
    {
        $orderType = $this->order_type;
        $this->reset();
        $this->order_type = $orderType;
        $this->dispatch('order.reset', $this->all());
    }

    /**
     * @return int|null
     */
    public function getClientBranchId(): ?int
    {
        return $this->client_branch_id;
    }

    public function setClientBranch(?ClientBranches $clientBranch = null): void
    {
        $this->clientBranch = $clientBranch;
    }

    /**
     * @return string|null
     */
    public function getRun(): ?string
    {
        return $this->run;
    }

    /**
     * @param string|null $run
     *
     * @return SearchOrders
     */
    public function setRun(?string $run): SearchOrders
    {
        $this->run = $run;

        return $this;
    }

    /**
     * @return \App\Models\ClientBranches|null
     */
    public function getClientBranch(): ?ClientBranches
    {
        return $this->clientBranch;
    }

    public function getBranchName(): ?string
    {
        return $this->clientBranch?->getLabel();
    }

    /**
     * @return string|null
     */
    public function getOrderNumber(): ?string
    {
        return $this->order_number;
    }

    /**
     * @return string|null
     */
    public function getCreatedAtDateRange(): ?string
    {
        return $this->created_at_date_range;
    }

    /**
     * @return string|null
     */
    public function getRealizationDateRange(): ?string
    {
        return $this->realization_date_range;
    }

    /**
     * @return string|null
     */
    public function getDelayedFault(): ?string
    {
        return $this->delayed_fault;
    }

    /**
     * @return string|null
     */
    public function getOrderType(): ?string
    {
        return $this->order_type;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @param string $order_type
     *
     * @return SearchOrders
     */
    public function setOrderType(string $order_type): SearchOrders
    {
        $this->order_type = $order_type;

        return $this;
    }

    /**
     * @param int|null $client_branch_id
     *
     * @return SearchOrders
     */
    public function setClientBranchId(?int $client_branch_id): SearchOrders
    {
        $this->client_branch_id = $client_branch_id;

        return $this;
    }

    /**
     * @param string|null $order_number
     *
     * @return SearchOrders
     */
    public function setOrderNumber(?string $order_number): SearchOrders
    {
        $this->order_number = $order_number;

        return $this;
    }

    /**
     * @param string|null $created_at_date_range
     *
     * @return SearchOrders
     */
    public function setCreatedAtDateRange(?string $created_at_date_range): SearchOrders
    {
        $this->created_at_date_range = $created_at_date_range;

        return $this;
    }

    /**
     * @param string|null $realization_date_range
     *
     * @return SearchOrders
     */
    public function setRealizationDateRange(?string $realization_date_range): SearchOrders
    {
        $this->realization_date_range = $realization_date_range;

        return $this;
    }

    /**
     * @param string|null $delayed_fault
     *
     * @return SearchOrders
     */
    public function setDelayedFault(?string $delayed_fault): SearchOrders
    {
        $this->delayed_fault = $delayed_fault;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getHasFile(): ?int
    {
        return $this->has_file;
    }

    /**
     * @param int|null $has_file
     *
     * @return SearchOrders
     */
    public function setHasFile(?int $has_file): SearchOrders
    {
        $this->has_file = $has_file;

        return $this;
    }

    public function getWorkStatus(): ?string
    {
        return $this->work_status;
    }

    public function setWorkStatus(?string $status): SearchOrders
    {
        $this->work_status = $status;

        return $this;
    }
}
