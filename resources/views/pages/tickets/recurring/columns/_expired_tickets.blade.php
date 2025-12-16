@php use App\Models\Tickets; @endphp
@php
    /**
     * @var array $ticketIds
     */
@endphp

@foreach($ticketIds as $ticketId)
    <a class="badge badge-light-info mb-1 d-block" href="{{ route('tickets.show', $ticketId) }}">
        <i class="fa fa-link" style="cursor: pointer"></i>
        {{ $ticketId }}
    </a>
@endforeach

