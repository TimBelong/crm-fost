@php use App\Models\Companies;use Diglactic\Breadcrumbs\Breadcrumbs;
  /**
  * @var Companies $company
  */
@endphp
<x-default-layout>

    @section('title')
        {{ __('Services') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('services.index') }}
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
                           class="form-control form-control-solid w-250px ps-13"
                           placeholder="{{ __('Search service') }}"
                           id="mySearchInput"/>
                </div>
                <!--end::Search-->
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add service-->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_service">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Service') }}
                    </button>
                    <!--end::Add service-->
                </div>
                <!--end::Toolbar-->

                <!--begin::Modal-->
                <livewire:services.add-service-modal :company="$company"></livewire:services.add-service-modal>
                <livewire:services.update-service-modal :company="$company"></livewire:services.update-service-modal>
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
                window.LaravelDataTables['services-table'].search(this.value).draw();
            });

            document.addEventListener('livewire:init', function () {
                Livewire.on('success', function () {
                    $('#kt_modal_add_service').modal('hide');
                    $('#kt_modal_update_service').modal('hide');
                    window.LaravelDataTables['services-table'].ajax.reload();
                });
            });

            const modal = document.querySelector('#kt_modal_update_service');

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.service', [e.relatedTarget.getAttribute('data-service-id'), {{ $company->getId()}}]);
            });
        </script>
    @endpush

</x-default-layout>
