@php use App\Models\Companies;use Diglactic\Breadcrumbs\Breadcrumbs; use \Illuminate\Support\Facades\Auth;
    /**
     * @var int $orderType
     * @var Companies $company
     */
@endphp
<x-default-layout>

    @section('title')
        {{ __('Orders') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('orders.index', $orderType) }}
    @endsection

    <livewire:orders.search-orders :orderType="$orderType"></livewire:orders.search-orders>

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flx justify-content-end">
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    @if(Auth::user()->canAny(['orders.create']))
                        <!--begin::Add order-->
                        <a href="{{ route('orders.create', ['type' => $orderType]) }}" class="btn btn-sm btn-primary">
                            {!! getIcon('plus', 'fs-2', '', 'i') !!}
                            {{ __('Add Order') }}
                        </a>
                        <!--end::Add order-->
                    @endif
                </div>
                <!--end::Toolbar-->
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

            $(document).on('click', '[data-kt-menu-trigger]', function(e) {
                $('.z-index-high').removeClass("z-index-high");
                $(this).addClass("z-index-high");
                $(this).closest("td").addClass("z-index-high");
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('[data-kt-menu-trigger], .menu-sub-dropdown').length) {
                    $('.z-index-high').removeClass("z-index-high");
                }
            });
        </script>
    @endpush

</x-default-layout>
