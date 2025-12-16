<x-default-layout>
    @section('title')
        {{ __('Branches Without Coordinates') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('branches.without-coordinates') }}
    @endsection

    <livewire:clients.search-client-branches></livewire:clients.search-client-branches>

    <div class="card">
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
                    window.LaravelDataTables['client-branches-table'].ajax.reload();
                });
            });
        </script>
    @endpush
</x-default-layout>