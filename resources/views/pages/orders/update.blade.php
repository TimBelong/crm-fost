<x-default-layout>

    @section('title')
        {{ __('Update Order') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('orders.update', $order) }}
    @endsection
    <livewire:orders.update-order :order="$order"></livewire:orders.update-order>
</x-default-layout>
