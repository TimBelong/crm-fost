@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Categories') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.categories.index') }}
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
                            data-bs-target="#kt_modal_add_ticket_category">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add category') }}
                    </button>
                    <!--end::Add car-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->

        <livewire:tickets.add-ticket-category-modal></livewire:tickets.add-ticket-category-modal>
        <livewire:tickets.update-ticket-category-modal></livewire:tickets.update-ticket-category-modal>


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
                        $('#kt_modal_add_ticket_category').modal('hide');
                        $('#kt_modal_update_ticket_category').modal('hide');
                        window.LaravelDataTables['tickets-categories-table'].ajax.reload();
                    });
                });

                const modal = document.querySelector('#kt_modal_update_ticket_category');

                modal.addEventListener('show.bs.modal', (e) => {
                    Livewire.dispatch('modal.update.ticket-categories', [e.relatedTarget.getAttribute('data-ticket-category-id')]);
                });

                const addModal = document.querySelector('#kt_modal_add_ticket_category');

                addModal.addEventListener('show.bs.modal', (e) => {
                    Livewire.dispatch('modal.add.ticket-category');
                });
        </script>
    @endpush

</x-default-layout>
