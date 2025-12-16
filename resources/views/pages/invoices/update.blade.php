<x-default-layout>

    @section('title')
        {{ __('Update invoice') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('invoices.update', $invoice) }}
    @endsection
    <livewire:invoices.update-invoice :invoice="$invoice"></livewire:invoices.update-invoice>
</x-default-layout>
