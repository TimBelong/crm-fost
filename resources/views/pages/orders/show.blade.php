<x-default-layout>

    @section('title')
        {{ __('Order details') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('orders.show', $order) }}
    @endsection

    <livewire:orders.show-order :order="$order"></livewire:orders.show-order>
</x-default-layout>

