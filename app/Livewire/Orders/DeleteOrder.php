<?php

declare(strict_types=1);

namespace App\Livewire\Orders;

use App\Services\OrdersService;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class DeleteOrder extends Component
{
    public $orderId;

    protected OrdersService $ordersService;

    public function mount()
    {
        $this->initializeOrdersService();
    }

    private function initializeOrdersService()
    {
        $this->ordersService = app(OrdersService::class);
    }

    public function deleteOrder($orderId)
    {
        $deleted = $this->ordersService->orderDelete($orderId);

        if ($deleted) {
            Session::flash('success', 'Order has been deleted successfully.');
        } else {
            Session::flash('error', 'Failed to delete order.');
        }
    }
}
