<div id="order-number-{{ $orderNumber }}"
     class="d-flex align-items-center fs-5 text-nowrap">
    @if(!empty($orderNumber))
        {{ $orderNumber }}
        <button class="btn btn-icon btn-sm btn-light clipboard-btn ms-2"
                data-clipboard-target="#order-number-{{$orderNumber}}"
                data-target="order-number-{{$orderNumber}}">
            <span class="fa fa-copy fs-5 text-muted"></span>
        </button>
    @else
        -
    @endif
</div>