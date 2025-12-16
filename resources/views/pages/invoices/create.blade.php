<x-default-layout>

    @section('title')
        {{ __('Create invoice') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('invoices.create') }}
    @endsection
    <livewire:invoices.add-invoice></livewire:invoices.add-invoice>
</x-default-layout>