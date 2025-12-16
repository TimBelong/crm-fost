@php use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
<x-default-layout>

    @section('title')
        {{ __('Wage rates') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('wage-rates.index') }}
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
                            data-bs-target="#kt_modal_add_wage_rates">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Wage rates') }}
                    </button>
                    <!--end::Add car-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <livewire:wage-rates.add-wage-rates-modal></livewire:wage-rates.add-wage-rates-modal>
        <livewire:wage-rates.update-wage-rates-modal></livewire:wage-rates.update-wage-rates-modal>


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
                    $('#kt_modal_add_wage_rates').modal('hide');
                    $('#kt_modal_update_wage_rates').modal('hide');
                    window.LaravelDataTables['wage-rates-table'].ajax.reload();
                });

                Livewire.on('rule-added', function () {
                    console.log('Rule added event received');
                });

                Livewire.on('debug', function (message) {
                    console.log('Debug:', message);
                });
            });

            const modal = document.querySelector('#kt_modal_update_wage_rates');

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.wage-rates', [e.relatedTarget.getAttribute('data-ticket-wage-rates-id')]);
            });

            const addModal = document.querySelector('#kt_modal_add_wage_rates');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add.wage_rates');
            });
        </script>
    @endpush

</x-default-layout>
