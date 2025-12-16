@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Materials') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('materials.index') }}
    @endsection

        <livewire:materials.search-materials></livewire:materials.search-materials>

        <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flx justify-content-end">
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add car-->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_materials">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Materials') }}
                    </button>
                    <!--end::Add car-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <livewire:materials.add-materials-modal></livewire:materials.add-materials-modal>
        <livewire:materials.update-materials-modal></livewire:materials.update-materials-modal>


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
                    $('#kt_modal_add_materials').modal('hide');
                    $('#kt_modal_update_materials').modal('hide');
                    window.LaravelDataTables['materials-table'].ajax.reload();
                });
            });

            const modal = document.querySelector('#kt_modal_update_materials');

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.materials', [e.relatedTarget.getAttribute('data-ticket-materials-id')]);
            });

            const addModal = document.querySelector('#kt_modal_add_materials');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add.materials');
            });
        </script>
    @endpush

</x-default-layout>