@php
    use App\Enums\TicketStatuses;
    use App\Models\Tickets;
    use App\Helpers\Html\TicketStatusesBadge;
 @endphp
@php
/**
* @var Tickets $ticket
*/
@endphp
<livewire:tickets.update-status :ticket="$ticket" wire:key="$ticket->getId()" />