@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Visits Schedule') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('visits-schedule.index') }}
    @endsection

    <livewire:visits-schedule.search-visits></livewire:visits-schedule.search-visits>

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                <!--begin::Search-->
                <div class="d-flex align-items-center position-relative my-1">
                    {!! getIcon('magnifier', 'fs-3 position-absolute ms-5') !!}
                    <input type="text" data-kt-user-table-filter="search"
                           class="form-control form-control-sm form-control-solid w-250px ps-13" placeholder="{{ __('Search Visit') }}"
                           id="mySearchInput"/>
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add supplier-->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_visit">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Visit') }}
                    </button>
                    <!--end::Add supplier-->
                </div>
                <!--end::Toolbar-->

                <!--begin::Modal-->
                <livewire:visits-schedule.add-visit-modal
                        :company="$company"></livewire:visits-schedule.add-visit-modal>
                <livewire:visits-schedule.update-visit-modal
                        :company="$company"></livewire:visits-schedule.update-visit-modal>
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

            document.getElementById('mySearchInput').addEventListener('keyup', function () {
                window.LaravelDataTables['visits-schedule-table'].search(this.value).draw();
            });

            document.addEventListener('livewire:init', function () {
                Livewire.on('success', function () {
                    $('#kt_modal_add_visit').modal('hide');
                    $('#kt_modal_update_visit').modal('hide');
                    window.LaravelDataTables['visits-schedule-table'].ajax.reload();
                });

                Livewire.on('visit.search', (aaa) => {
                    window.LaravelDataTables['visits-schedule-table'].ajax.reload();
                });

                Livewire.on('visit.reset', () => {
                    resetFormValues('#search-form');
                    window.LaravelDataTables['visits-schedule-table'].ajax.reload();
                });
            });

            const modal = document.querySelector('#kt_modal_update_visit');

            modal.addEventListener('shown.bs.modal', (e) => {
                Livewire.dispatch('modal.update.visit', [e.relatedTarget.getAttribute('data-visit-id'), {{ $company->getId()}}]);
            });

            const addModal = document.querySelector('#kt_modal_add_visit');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add.visit', [{{ $company->getId()}}]);
            });

        </script>
    @endpush

</x-default-layout>
