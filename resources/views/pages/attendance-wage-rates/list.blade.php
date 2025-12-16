@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Default wage rate settings') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('attendance-wage-rates.index') }}
    @endsection

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flx justify-content-end">
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add attendance wage rate-->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_attendance_wage_rates">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Rate') }}
                    </button>
                    <!--end::Add attendance wage rate-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <livewire:attendance-wage-rates.add-attendance-wage-rates-modal></livewire:attendance-wage-rates.add-attendance-wage-rates-modal>
        <livewire:attendance-wage-rates.update-attendance-wage-rates-modal></livewire:attendance-wage-rates.update-attendance-wage-rates-modal>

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
                    $('#kt_modal_add_attendance_wage_rates').modal('hide');
                    $('#kt_modal_update_attendance_wage_rates').modal('hide');
                    window.LaravelDataTables['attendance-wage-rates-table'].ajax.reload();
                });
            });

            const modal = document.querySelector('#kt_modal_update_attendance_wage_rates');

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.attendance-wage-rates', [e.relatedTarget.getAttribute('data-attendance-wage-rates-id')]);
            });

            const addModal = document.querySelector('#kt_modal_add_attendance_wage_rates');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add.attendance_wage_rates');
            });
        </script>
    @endpush

</x-default-layout>

