@php
    use App\Helpers\BoolBadge;
    use App\Models\Orders;
    use App\Helpers\Html\HasInvoiceBadge;
@endphp
@php
    /**
     * @var Orders $order
     */
@endphp

<div wire:ignore.self>
    <select id='order_has_invoice_{{ $order->getId() }}'
            class="form-select form-select-solid text-white form-select-sm fs-9 {{ HasInvoiceBadge::render($hasInvoice) }}"
            wire:model="hasInvoice" wire:change="updateHasInvoice">
        <option value="1" {{ ($hasInvoice ?? 0) == 1 ? 'selected' : '' }}>
            {{ __('Yes') }}
        </option>
        <option value="0" {{ ($hasInvoice ?? 0) == 0 ? 'selected' : '' }}>
            {{ __('No') }}
        </option>
    </select>
</div>
