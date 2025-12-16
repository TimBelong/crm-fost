<x-default-layout>

    @section('title')
        {{ __('Order files') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('orders.files', $order) }}
    @endsection

    <livewire:orders.show-files :order="$order"></livewire:orders.show-files>
</x-default-layout>
