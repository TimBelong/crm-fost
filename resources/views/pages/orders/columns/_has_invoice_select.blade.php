@php
    use App\Models\Orders;
@endphp
@php
/**
* @var Orders $order
*/
@endphp
<livewire:orders.update-has-invoice :order="$order" wire:key="has_invoice_{{ $order->getId() }}" />
