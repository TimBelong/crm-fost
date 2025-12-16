@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Transportation') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('transportation.index') }}
    @endsection

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flx justify-content-end">
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add car-->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_transportation">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Transportation') }}
                    </button>
                    <!--end::Add car-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <livewire:transportation.add-transportation-modal></livewire:transportation.add-transportation-modal>
        <livewire:transportation.update-transportation-modal></livewire:transportation.update-transportation-modal>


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
                    $('#kt_modal_add_transportation').modal('hide');
                    $('#kt_modal_update_transportation').modal('hide');
                    window.LaravelDataTables['transportation-table'].ajax.reload();
                });
            });

            const modal = document.querySelector('#kt_modal_update_transportation');

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.transportation', [e.relatedTarget.getAttribute('data-ticket-transportation-id')]);
            });

            const addModal = document.querySelector('#kt_modal_add_transportation');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add.transportation');
            });
        </script>
    @endpush

</x-default-layout>