<?php

namespace App\Livewire\Orders;

use App\Models\Orders;
use Livewire\Component;
use Throwable;
use Livewire\Attributes\On;

class UpdateHasInvoice extends Component
{
    public ?Orders $order = null;
    public ?int $hasInvoice = null;

    public function render()
    {
        return view('pages/orders.livewire.update-has-invoice');
    }

    public function mount(): void
    {
        $this->setHasInvoice($this->order->getHasInvoice() === 1 ? 1 : 0);
    }

    #[On('updateHasInvoice')]
    public function updateHasInvoice()
    {
        try {
            $this->order->setHasInvoice($this->getHasInvoice());
            $this->order->save();

            $this->dispatch('success', __('Invoice status updated'));
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    /**
     * @return \App\Models\Orders|null
     */
    public function getOrder(): ?Orders
    {
        return $this->order;
    }

    /**
     * @param \App\Models\Orders|null $order
     *
     * @return UpdateHasInvoice
     */
    public function setOrder(?Orders $order): UpdateHasInvoice
    {
        $this->order = $order;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getHasInvoice(): ?int
    {
        return $this->hasInvoice;
    }

    /**
     * @param int|null $hasInvoice
     *
     * @return UpdateHasInvoice
     */
    public function setHasInvoice(?int $hasInvoice): UpdateHasInvoice
    {
        $this->hasInvoice = $hasInvoice;

        return $this;
    }
}
