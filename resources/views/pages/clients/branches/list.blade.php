@php use App\Models\Clients;use Diglactic\Breadcrumbs\Breadcrumbs; @endphp
@php
    /**
     * @var Clients $client
     */
@endphp

<x-default-layout>

    @section('title')
        {{ __('Branches') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('client.branches.index', $client) }}
    @endsection
        <livewire:clients.search-client-branches></livewire:clients.search-client-branches>
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flex justify-content-end">
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add service-->
                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_client_branch">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Branch') }}
                    </button>
                    <!--end::Add service-->
                </div>
                <!--end::Toolbar-->

                <!--begin::Modal-->
                <livewire:clients.branches.add-branch-modal :client="$client"></livewire:clients.branches.add-branch-modal>
                <livewire:clients.branches.update-branch-modal :client="$client"></livewire:clients.branches.update-branch-modal>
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
            $(document).ready(function () {

                $('#service_select').select2({
                    ajax: {
                        url: '{{ route('client.branches.list') }}',
                        dataType: 'json',
                        data: selectDataTerm,
                        delay: 100,
                        processResults: processResults
                    },
                    templateResult: formatSelectItem,
                    templateSelection: formatSelectItemSelection,
                    allowClear: true
                }).on('select2:select', function (e) {
                    var data = e.params.data;
                    Livewire.dispatch('modal.change.branch', [data.id, data.text]);
                })
            })

            document.addEventListener('livewire:init', function () {
                Livewire.on('success', function () {
                    $('#kt_modal_add_service').modal('hide');
                    $('#kt_modal_update_service').modal('hide');
                    $('#kt_modal_add_client_branch').modal('hide');
                    $('#kt_modal_update_client_branch').modal('hide');
                    window.LaravelDataTables['client-branches-table'].ajax.reload();
                });
                Livewire.hook('morph.updated', ({el, component}) => {
                    if(el.id === 'map_update'){
                        initMap('update');
                    }
                })
            });

            const modal = document.querySelector('#kt_modal_update_client_branch');

            // Initialize and add the map
            let map;

            async function initMap(action) {
                const mapElement = document.getElementById('map_' + action);
                const latitude = parseFloat(mapElement.getAttribute('data-latitude'));
                const longitude = parseFloat(mapElement.getAttribute('data-longitude'));

                if (!isNaN(latitude) && !isNaN(longitude)) {
                    const position = { lat: latitude, lng: longitude };

                    // Request needed libraries.
                    //@ts-ignore
                    const { Map } = await google.maps.importLibrary("maps");
                    const { AdvancedMarkerElement } = await google.maps.importLibrary("marker");

                    map = new Map(document.getElementById('map_' + action), {
                        center: position,
                        zoom: 18,
                        mapId: "4504f8b37365c3d0",
                    });

                    const marker = new AdvancedMarkerElement({
                        map: map,
                        position: position,
                        title: "Branch Location",
                    });
                } else {
                    console.error("Invalid coordinates!");
                }
            }

            modal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.update.branch', [e.relatedTarget.getAttribute('data-branch-id'), {{ $client->getId() }}]);
            });
        </script>
    @endpush

</x-default-layout>
