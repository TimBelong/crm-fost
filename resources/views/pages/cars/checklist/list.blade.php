@php  use App\Enums\FileTypes; use App\Enums\FileRelationTypes; use App\Enums\PhotoStatuses; use Yiisoft\Json\Json;@endphp

<x-default-layout>

    @section('title')
        {{ __('Car checklist') }}
    @endsection

        <div class="card">
            <div class="card-body py-4">
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add car-->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_add_car_control">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Checklist') }}
                    </button>
                    <!--end::Add car-->
                    <livewire:cars.add-car-control-modal :carId="$car->id"></livewire:cars.add-car-control-modal>
                </div>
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
                        $('#kt_modal_add_car_control').modal('hide');
                        window.LaravelDataTables['cars-checklist-table'].ajax.reload();
                    });
                });

                const addModal = document.querySelector('#kt_modal_add_car_control');

                addModal.addEventListener('show.bs.modal', (e) => {
                    Livewire.dispatch('modal.add.car');
                });
            </script>
        @endpush
</x-default-layout>

