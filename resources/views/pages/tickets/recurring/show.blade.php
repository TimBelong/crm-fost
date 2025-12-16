<x-default-layout>
        @section('title')
            {{ __('Ticket details') }} #{{ $ticket->getId() }}
        @endsection

        <livewire:tickets.recurring.show :ticket="$ticket"></livewire:tickets.recurring.show>
</x-default-layout>
