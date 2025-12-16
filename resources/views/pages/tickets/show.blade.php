@php
    use App\Models\Companies;

 /**
  * @var Companies $company
  */
@endphp
<x-default-layout>
        @section('title')
            {{ __('Ticket details') }} #{{ $ticket->getId() }}
        @endsection

        <livewire:tickets.show-ticket :ticket="$ticket"></livewire:tickets.show-ticket>
</x-default-layout>
