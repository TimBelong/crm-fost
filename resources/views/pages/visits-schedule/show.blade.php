<x-default-layout>

    @section('title')
        {{ __('Visit details') }}
    @endsection

    <livewire:visits-schedule.show-visit :visit="$visit" :originalVisit="$originalVisit" :visitOrders="$visitOrders"></livewire:visits-schedule.show-visit>
</x-default-layout>
