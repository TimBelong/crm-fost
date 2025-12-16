@php use Diglactic\Breadcrumbs\Breadcrumbs; use App\Enums\EmployeeRoles;@endphp
<x-default-layout>

    @section('title')
        {{ __(isset($employeeType) && $employeeType === EmployeeRoles::SUBSUPPLIER ? 'Subsupplier' : 'Employees') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render(isset($employeeType) && $employeeType === EmployeeRoles::SUBSUPPLIER ? 'employees.subsupplier' : 'employees.index') }}
    @endsection

    @include('pages.employees.employees-without-residence-permit', ['employeesWithoutResidencePermit' => $employeesWithoutResidencePermit])

    <livewire:employees.search-employees></livewire:employees.search-employees>

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flex justify-content-end">
            <!--begin::Card title-->
            <!--begin::Card title-->
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div data-kt-user-table-toolbar="base">
                    <!--begin::Add employee-->
                    <a href="{{ route('employees.create') }}" class="btn btn-sm btn-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Employee') }}
                    </a>
                    <!--end::Add employee-->
                </div>
                <!--end::Toolbar-->

                <!--begin::Modal-->
                <livewire:ticket-migration.migrate-tickets-modal></livewire:ticket-migration.migrate-tickets-modal>
                <!--end::Modal-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->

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
                    $('#kt_modal_migrate_ticket').modal('hide');
                    window.LaravelDataTables['employees-table'].ajax.reload();
                });
            });

            const migrateModal = document.querySelector('#kt_modal_migrate_ticket');

            migrateModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.migrate.ticket', [e.relatedTarget.getAttribute('data-employee-id')]);
            });
        </script>
    @endpush

</x-default-layout>
