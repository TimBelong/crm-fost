<x-default-layout>

    @section('title')
        {{ __('Add Supplier') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('suppliers.create') }}
    @endsection
    <livewire:suppliers.add-supplier :companyId="$companyId"></livewire:suppliers.add-supplier>
</x-default-layout>