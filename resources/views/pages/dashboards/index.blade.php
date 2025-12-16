<x-default-layout>

    @section('title')
        {{ __('Dashboard') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('dashboard') }}
    @endsection

    @if(Auth::user()?->hasAnyRole(['administrator', 'client', 'superadmin']))
        <livewire:orders.order-stats></livewire:orders.order-stats>
        <livewire:visits-schedule.dashboard-visits></livewire:visits-schedule.dashboard-visits>
        <livewire:visits-schedule.extend-visit-modal></livewire:visits-schedule.extend-visit-modal>
    @endif

    @push('scripts')
        <script>
            document.addEventListener('livewire:init', function () {
                Livewire.on('success', function () {
                    $('#kt_modal_extend_visit').modal('hide');
                });
            });

            const extendModal = document.querySelector('#kt_modal_extend_visit');

            extendModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.extend.visit', [e.relatedTarget.getAttribute('data-visit-id')]);
            });
        </script>
    @endpush
</x-default-layout>

