@php use App\Models\Tickets;
    /**
     * @var Tickets $ticket
     */
@endphp
<x-default-layout>
    @section('title')
        {{ __('Ticket deadline extension declined') }}
    @endsection

    <div class="card pt-5 px-5 col-12 col-m-6 col-xl-4">
        <div class="alert alert-danger mb-5 p-5" role="alert">
            <h4 class="alert-heading">{{ __('Declined!') }}</h4>
            <p>
                {{ __('The request to extend the deadline for Ticket #:ticketId has been declined.', ['ticketId' => $ticket->getId()]) }}
            </p>
            <div class="border-bottom border-white opacity-20 mb-5"></div>
            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-sm btn-primary">
                {{ __('Ticket details') }}
            </a>
        </div>
    </div>
</x-default-layout>