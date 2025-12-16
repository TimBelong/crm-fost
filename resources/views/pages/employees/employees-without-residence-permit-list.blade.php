@php use App\Enums\EmployeeRoles @endphp

<x-default-layout>
    @section('title')
        {{ __(isset($employeeType) && $employeeType === EmployeeRoles::SUBSUPPLIER ? 'Subsuppliers Without Residence Permit' : 'Employees Without Residence Permit') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('employees.without-residence-permit', $employeeType ?? 'company') }}
    @endsection
    <livewire:employees.search-employees></livewire:employees.search-employees>

    <div class="card">
        <!--begin::Card body-->
        <div class="card-body py-4">
            <!--begin::Table-->
            <div class="table-responsive">
                {{ $dataTable->table() }}
            </div>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>

    @push('scripts')
        {{ $dataTable->scripts() }}
        <script>
            document.addEventListener('livewire:init', function () {
                Livewire.on('success', function () {
                    window.LaravelDataTables['employees-table'].ajax.reload();
                });
            });
        </script>
    @endpush
</x-default-layout>