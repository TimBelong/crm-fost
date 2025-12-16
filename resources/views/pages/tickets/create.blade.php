<x-default-layout>

    @section('title')
        {{ __('Create ticket') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.create') }}
    @endsection
    <livewire:tickets.add-ticket></livewire:tickets.add-ticket>
</x-default-layout>