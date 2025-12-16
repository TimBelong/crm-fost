<x-default-layout>

    @section('title')
        {{ __('Update Branch') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('clients.branches.update', $branch) }}
    @endsection
    <livewire:clients.branches.update :branch="$branch"></livewire:clients.branches.update>

    @push('scripts')
        @include('pages.clients.branches.livewire._scripts.init-map')
        <script>
            let map, infoWindow, draggableMarker, geocoding, currentLatitude, currentLongitude;

            initMap('update');

            $('#kt_modal_update_client_branch_form').on('submit', function (event) {
                event.preventDefault();

                if(currentLatitude && currentLongitude){
                    Livewire.dispatch('client.branch.update.latitude', [`${currentLatitude}`, currentLatitude]);
                    Livewire.dispatch('client.branch.update.longitude', [`${currentLongitude}`, currentLongitude]);
                }

                setTimeout(() => {
                    this.submit();
                }, 1000);
            });
        </script>
        @endpush
</x-default-layout>
