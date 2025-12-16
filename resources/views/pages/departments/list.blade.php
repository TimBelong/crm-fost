@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Departments') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('departments.index') }}
    @endsection

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flx justify-content-end">
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add car-->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_ticket_departments">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add department') }}
                    </button>
                    <!--end::Add car-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <livewire:tickets.add-ticket-department-modal></livewire:tickets.add-ticket-department-modal>
        <livewire:tickets.update-ticket-department-modal></livewire:tickets.update-ticket-department-modal>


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
                        $('#kt_modal_add_ticket_departments').modal('hide');
                        $('#kt_modal_update_ticket_departments').modal('hide');
                        window.LaravelDataTables['departments-table'].ajax.reload();
                    });
                });

                const modal = document.querySelector('#kt_modal_update_ticket_departments');

                modal.addEventListener('show.bs.modal', (e) => {
                    Livewire.dispatch('modal.update.ticket-departments', [e.relatedTarget.getAttribute('data-ticket-department-id')]);
                });

                const addModal = document.querySelector('#kt_modal_add_ticket_departments');

                addModal.addEventListener('show.bs.modal', (e) => {
                    Livewire.dispatch('modal.add.ticket-departments');
                });
        </script>
    @endpush

</x-default-layout>
