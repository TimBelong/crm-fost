<x-default-layout>

    @section('title')
        {{ __('Create ticket') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.create') }}
    @endsection
    <livewire:tickets.recurring.add></livewire:tickets.recurring.add>
</x-default-layout>