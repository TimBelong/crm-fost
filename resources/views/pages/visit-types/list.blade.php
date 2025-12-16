@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Visit Types') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('visit-types.index') }}
    @endsection

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    {!! getIcon('magnifier', 'fs-3 position-absolute ms-5') !!}
                    <input type="text" data-kt-user-table-filter="search"
                           class="form-control form-control-sm form-control-solid w-250px ps-13"
                           placeholder="{{ __('Search visit type') }}"
                           id="mySearchInput"/>
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add visit type-->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_visit_type">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Visit Type') }}
                    </button>
                    <!--end::Add visit type-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->

        <livewire:visit-types.add-visit-type-modal></livewire:visit-types.add-visit-type-modal>
        <livewire:visit-types.update-visit-type-modal></livewire:visit-types.update-visit-type-modal>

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
            document.getElementById('mySearchInput').addEventListener('keyup', function () {
                window.LaravelDataTables['visit-types-table'].search(this.value).draw();
            });

            document.addEventListener('livewire:init', function () {
                Livewire.on('success', function () {
                    $('#kt_modal_add_visit_type').modal('hide');
                    $('#kt_modal_update_visit_type').modal('hide');
                    window.LaravelDataTables['visit-types-table'].ajax.reload();
                });
            });

            const modal = document.querySelector('#kt_modal_update_visit_type');

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.visit-types', [e.relatedTarget.getAttribute('data-visit-type-id')]);
            });

            const addModal = document.querySelector('#kt_modal_add_visit_type');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add.visit-types');
            });
        </script>
    @endpush

</x-default-layout>

