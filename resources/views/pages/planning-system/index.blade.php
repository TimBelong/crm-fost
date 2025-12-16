<x-default-header-layout>
    @section('title')
        {{ __('Planning System') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('planning-system.index') }}
    @endsection

    <livewire:planning-system.planning-system/>
    <livewire:planning-system.add-visit-modal></livewire:planning-system.add-visit-modal>
    <livewire:planning-system.add-employee-modal></livewire:planning-system.add-employee-modal>
    <livewire:planning-system.extend-visits-modal></livewire:planning-system.extend-visits-modal>

    @push('scripts')
        @include('pages.planning-system.livewire._scripts.init-drag-and-drop')
        <script>
            document.addEventListener('livewire:init', function () {
                Livewire.on('success', () => {
                    $('#kt_modal_add_visit').modal('hide');
                    $('#kt_modal_add_employee').modal('hide');
                    $('#kt_modal_extend_visits').modal('hide');
                });
            });

            const addModal = document.querySelector('#kt_modal_add_visit');

            addModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.add-new.visit', [{{ $company->getId()}}]);
            });

            const extendModal = document.querySelector('#kt_modal_extend_visits');

            extendModal.addEventListener('show.bs.modal', (e) => {
                Livewire.dispatch('modal.extend-visits', [e.relatedTarget.getAttribute('data-shift-id')]);
            });
        </script>
    @endpush
</x-default-header-layout>