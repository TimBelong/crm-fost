@php use App\Enums\OrderPolicy;use App\Models\Orders; @endphp
@php
    /**
     * @var Orders $order
     */
@endphp
@if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
<select id='order_dph_{{ $order->getId() }}'
        class="form-select form-select-solid dt-dph-select form-select-sm fs-9"
        data-placeholder="{{ __('Select an option') }}"
        data-url="{{ route('orders.update-dph') }}"
        data-csrf="{{ csrf_token() }}"
        data-order-id="{{ $order->getId() }}"
        data-hide-search="true">
    <option></option>
    @foreach(OrderPolicy::listData() as $status => $label)
        @if($order->getDph()===$status)
            <option value="{{ $status }}" selected>
                {{ __($label)  }}
            </option>
        @else
            <option value="{{ $status }}">
                {{ __($label)  }}
            </option>
        @endif
    @endforeach
</select>
@else
    {{ __(OrderPolicy::getLabel($order->getDph())) }}
@endif