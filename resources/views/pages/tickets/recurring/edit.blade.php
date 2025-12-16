@php use App\Models\Tickets; @endphp
@php
    /**
     * @var Tickets $ticket
     */
@endphp
<x-default-layout>

    @section('title')
        {{ __('Edit ticket') }} #{{ $ticket->getId() }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('tickets.edit', $ticket) }}
    @endsection
    <livewire:tickets.recurring.edit :ticket="$ticket"></livewire:tickets.recurring.edit>
</x-default-layout>