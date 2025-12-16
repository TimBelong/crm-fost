@php use App\Models\Orders; use Illuminate\Support\Facades\Auth;@endphp
@php
    /**
     * @var Orders $order
     */
@endphp


<a href="#" class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm" data-kt-menu-trigger="click"
   data-kt-menu-placement="bottom-end">
    {{ __('Actions') }}
    <i class="ki-duotone ki-down fs-5 ms-1"></i>
</a>
<!--begin::Menu-->
<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
     data-kt-menu="true">
    <!--begin::Menu item-->
    <div class="menu-item px-3">
        @if(Auth::user()->canAny(['orders.update']))
            <a href="{{ route('orders.update', compact('order')) }}"
               class="menu-link px-3 fs-.7"
               data-client-id="{{ $order->getId() }}">
                {{ __('Edit') }}
            </a>
        @endif

        <a href="{{ route('orders.show', compact('order')) }}"
           class="menu-link px-3 fs-.7"
           data-client-id="{{ $order->getId() }}">
            {{ __('View') }}
        </a>

        @if(Auth::user()->canAny(['orders.delete']))
            <a href="#" id="delete-order-{{ $order->getId() }}"
                    data-record-id="{{ $order->getId() }}"
                    data-record-instance="{{ getClassName($order::class) }}"
                    data-dt-instance="orders-table"
                    class="menu-link px-3 fs-.7 delete-record-btn">
                {{ __('Delete') }}
            </a>
        @endif
    </div>
</div>
