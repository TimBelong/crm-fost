<x-default-layout>

    @section('title')
        {{ __('Update Employee') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('employees.update', $employee) }}
    @endsection
    <livewire:employees.update-employee :companyId="$companyId" :employee="$employee"></livewire:suppliers.update-supplier>
</x-default-layout>