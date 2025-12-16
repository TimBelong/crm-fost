<?php

declare(strict_types=1);

namespace App\Livewire\Orders;

use App\Services\OrdersService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class OrderStats extends Component
{
    protected OrdersService $ordersService;
    
    public int $currentMonth;
    public int $currentYear;

    public function __construct()
    {
        $this->ordersService = app(OrdersService::class);
    }

    public function mount(): void
    {
        $now = Carbon::now();
        $this->currentMonth = now()->month;
        $this->currentYear = now()->year;
    }

    public function previousMonth(): void
    {
        $currentDate = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $previousMonth = $currentDate->subMonth();
        
        $this->currentMonth = $previousMonth->month;
        $this->currentYear = $previousMonth->year;
    }

    public function nextMonth(): void
    {
        $currentDate = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $nextMonth = $currentDate->addMonth();
        
        $this->currentMonth = $nextMonth->month;
        $this->currentYear = $nextMonth->year;
    }

    public function currentMonth(): void
    {
        $now = Carbon::now();
        $this->currentMonth = $now->month;
        $this->currentYear = $now->year;
    }

    public function render(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        $dateFrom = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->startOfMonth();
        $dateTo = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->endOfMonth();
        
        $ordersStats = $this->ordersService->ordersStats(
            Auth::user()?->getActiveCompanyId(),
            $dateFrom,
            $dateTo
        );

        $currentDate = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        
        return view('pages/orders.livewire.order-stats', [
            'totalOrders' => $ordersStats->getTotal(),
            'regularOrders' => $ordersStats->getRegular(),
            'cumulativeOrders' => $ordersStats->getCumulative(),
            'regularOrdersDone' => $ordersStats->getRegularDone(),
            'cumulativeOrdersDone' => $ordersStats->getCumulativeDone(),
            'ordersWithoutDoneStatus' => $ordersStats->getOpen(),
            'ordersWithoutClientNotificationEmail' => $ordersStats->getOrdersWithoutClientNotificationEmail(),
            'ordersWorkNotDone' => $ordersStats->getWorkNotDone(),
            'monthName' => $currentDate->format('F'),
            'yearNumber' => $currentDate->format('Y'), 
        ]);
    }
}
