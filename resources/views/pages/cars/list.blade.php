@php
    use Diglactic\Breadcrumbs\Breadcrumbs;
@endphp

<x-default-layout>
    @section('title')
        {{ __('Cars List') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('cars.index') }}
    @endsection

        <livewire:cars.search-cars></livewire:cars.search-cars>

        <div class="card">
        <div class="card-body py-4">
            <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                <!--begin::Add car-->
                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_car">
                    {!! getIcon('plus', 'fs-2', '', 'i') !!}
                    {{ __('Add Car') }}
                </button>
                <!--end::Add car-->
            </div>
            <livewire:cars.add-car-modal></livewire:cars.add-car-modal>
            <livewire:cars.update-car-modal></livewire:cars.update-car-modal>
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
                    $('#kt_modal_add_car').modal('hide');
                    $('#kt_modal_update_car').modal('hide');
                    window.LaravelDataTables['cars-table'].ajax.reload();
                });
            });

            const modal = document.querySelector('#kt_modal_update_car');

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.car', [e.relatedTarget.getAttribute('data-car-id')]);
            });

            const addModal = document.querySelector('#kt_modal_add_car');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add.car');
            });
        </script>
    @endpush
</x-default-layout>