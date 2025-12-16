
<x-default-layout>

    @section('title')
        {{ __('Add Employee') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('employees.create') }}
    @endsection
    <livewire:employees.add-employee :companyId="$companyId"></livewire:employees.add-employee>
</x-default-layout>