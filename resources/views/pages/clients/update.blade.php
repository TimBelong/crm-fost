<x-default-layout>

    @section('title')
        {{ __('Client settings') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('client.update', $client) }}
    @endsection

    <livewire:clients.client-settings :client="$client"></livewire:clients.client-settings>
</x-default-layout>
