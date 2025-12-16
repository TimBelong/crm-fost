@php use App\Models\Orders; @endphp
@php
    /**
     * @var Orders $order
     */
@endphp
<input
        id="order-order-{{$order->getId()}}"
        class="form-control form-control-solid form-control-sm w-50px dt-order-order"
        data-order-id="{{ $order->getId() }}"
        data-csrf="{{ csrf_token() }}"
        data-url="{{ route('orders.update-row-order') }}"
        value="{{$order->getOrder()}}">