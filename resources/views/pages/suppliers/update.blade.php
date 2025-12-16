<x-default-layout>

    @section('title')
        {{ __('Update Supplier') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('suppliers.update', $supplier) }}
    @endsection
    <livewire:suppliers.update-supplier :companyId="$companyId" :supplier="$supplier"></livewire:suppliers.update-supplier>
</x-default-layout>
