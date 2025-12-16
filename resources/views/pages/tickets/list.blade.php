@php use Diglactic\Breadcrumbs\Breadcrumbs;use Yajra\DataTables\Html\Builder;  @endphp
@php
    /**
     * @var Builder $dataTable
     * @var bool $closedTickets
     * @var string $title
     */
@endphp
<x-default-layout>

    @section('title')
        {{ $title }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.closed') }}
    @endsection

    <livewire:tickets.search-tickets :closedTickets="$closedTickets"></livewire:tickets.search-tickets>
    <livewire:tickets.extend-deadline-modal></livewire:tickets.extend-deadline-modal>

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6 d-flx justify-content-end">
            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add order-->
                    <a href="{{ route('tickets.create') }}" class="btn btn-sm btn-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add ticket') }}
                    </a>
                    <!--end::Add order-->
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
                        $('#kt_modal_extend_due_date').modal('hide');
                    });
                });

                const modal = document.querySelector('#kt_modal_extend_due_date');

                modal.addEventListener('show.bs.modal', (e) => {
                    Livewire.dispatch('modal.extend.ticket', [e.relatedTarget.getAttribute('data-record-id')]);
                });
            </script>
    @endpush

</x-default-layout>
