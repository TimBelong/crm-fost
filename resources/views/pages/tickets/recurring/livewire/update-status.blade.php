@php
    use App\Enums\TicketStatuses;
    use App\Helpers\Html\TicketStatusesBadge;
@endphp

<div wire:ignore.self>
    <select id='ticket_status_{{ $ticket->getId() }}'
            class="form-select form-select-solid text-white dt-status-select form-select-sm fs-9 {{ TicketStatusesBadge::render($ticket->getStatus()) }}"
            wire:model="status" wire:change="updateStatus">
        <option></option>
        @foreach(TicketStatuses::regularListData() as $status => $label)
            @if($ticket->getStatus()===$status)
                <option value="{{ $status }}" selected>
                    {{ __($label)  }}
                </option>
            @else
                <option value="{{ $status }}">
                    {{ __($label)  }}
                </option>
            @endif
        @endforeach
    </select>
</div>