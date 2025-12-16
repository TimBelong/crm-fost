<x-default-layout>

    @section('title')
        {{ __('Create Order') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('orders.create') }}
    @endsection
    <livewire:orders.add-order :orderType="$orderType"></livewire:orders.add-order>
</x-default-layout>