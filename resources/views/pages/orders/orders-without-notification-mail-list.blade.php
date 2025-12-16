<x-default-layout>
    @section('title')
        {{ __('Orders Without Notification Mail') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('orders.without-notification-mail') }}
    @endsection

    <livewire:orders.search-orders :orderType="$orderType"></livewire:orders.search-orders>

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
                    window.LaravelDataTables['orders-table'].ajax.reload();
                });

                Livewire.on('order.search', () => {
                    window.LaravelDataTables['orders-table'].ajax.reload();
                });

                Livewire.on('order.reset', () => {
                    resetFormValues('#search-form');
                    window.LaravelDataTables['orders-table'].ajax.reload();
                });
            });
        </script>
    @endpush
</x-default-layout>