@php
    use App\Enums\Recurrence;use Illuminate\Support\Facades\Auth;
    use App\Enums\TicketTypes;
    use App\Helpers\BoolBadge;use App\Helpers\Html\TicketPrioritiesBadge;
    use App\Models\Tickets;
    use Carbon\Carbon;
@endphp
@php

    /**
     * @var Tickets $ticket
     */
@endphp

<div class="card">
    <div class="card-header">
        <h3 class="card-title"></h3>
        <div class="card-toolbar">
            @if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                <button class="btn btn-sm btn-light-primary me-2"
                        wire:click="sendStatusRequest();">
                    {{__('Status request')}}
                </button>
                <button class="btn btn-sm btn-light-primary me-2"
                        data-record-id="{{ $ticket->getId() }}"
                        data-bs-toggle="modal"
                        data-bs-target="#kt_modal_extend_due_date">
                    {{__('Extend due date')}}
                </button>
                <a href="{{ route('tickets.recurring.edit', ['ticket' => $ticket]) }}"
                   class="btn btn-icon btn-sm btn-light-primary">
                    <i class="bi bi-pencil-fill"></i>
                </a>
            @endif
        </div>
    </div>
    <!--begin::Form-->
    <div class="card-body">
        <!--begin::Scroll-->
        <table class="table table-striped table-bordered">
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{ __('Subject') }}
                    </h3>
                </th>
                <td>
                    {{$ticket->getTitle()}}
                </td>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{ __('Company') }}
                    </h3>
                </th>
                <td>
                    {{ $ticket->company?->getName() ?? __('All')}}
                </td>
            </tr>
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Due date')}}
                    </h3>
                </th>
                <td>
                    {{Carbon::parse($ticket->getDueDate())?->tz(config('app.timezone_display'))->format('d.m.Y H:i')}}
                </td>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{ __('Departments') }}
                    </h3>
                </th>
                <td>
                    @if($ticket->departments->isNotEmpty())
                        <ul class="list-unstyled">
                            @foreach($ticket->departments as $department)
                                <li>{{ $department->getName() }}</li>
                            @endforeach
                        </ul>
                    @else
                        {{ __('No departments') }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Reminder date')}}
                    </h3>
                </th>
                <td>
                    {{Carbon::parse($ticket->getRemindDate())?->tz(config('app.timezone_display'))->format('d.m.Y H:i')}}
                </td>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Supervisor')}}
                    </h3>
                </th>
                <td>
                    {{ $ticket->supervisor->getFullName() }}
                </td>
            </tr>
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{ __('Status') }}
                    </h3>
                </th>
                <td>
                    <livewire:tickets.update-status :ticket="$ticket" wire:key="$ticket->getId()"/>
                </td>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Assignees')}}
                    </h3>
                </th>
                <td>
                    @if($ticket->assignedTo->isNotEmpty())
                        <ul class="list-unstyled">
                            @foreach($ticket->assignedTo as $assignee)
                                <li>{{ $assignee->getFullName() }}</li>
                            @endforeach
                        </ul>
                    @else
                        {{ __('No assignees') }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Resolved date')}}
                    </h3>
                </th>
                <td>
                    {{$ticket->getResolvedDate()}}
                </td>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Priority')}}
                    </h3>
                </th>
                <td>
                    {!! TicketPrioritiesBadge::render($ticket->getPriority()) !!}
                </td>
            </tr>
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Closed date')}}
                    </h3>
                </th>
                <td>
                    {{$ticket->getClosedDate()}}
                </td>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Type')}}
                    </h3>
                </th>
                <td>
                    {{TicketTypes::getLabel($ticket->getType()) }}
                </td>
            </tr>
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Reopened date')}}
                    </h3>
                </th>
                <td>
                    {{$ticket->getReopenedDate()}}
                </td>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Is Expired')}}
                    </h3>
                </th>
                <td>
                    {!! BoolBadge::reverse($ticket->isExpired()) !!}
                </td>
            </tr>
            <tr>
                <th>
                    <h3 class="fw-semibold fs-6 mb-2">
                        {{__('Recurrence') }}
                    </h3>
                </th>
                <td>
                    {{ __(Str::ucfirst(Recurrence::toValue($ticket->getRecurrence()))) }}
                </td>
            </tr>
            @if ($ticket->isRecurring())
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-2">
                            {{__('Related tickets')}}
                        </h3>
                    </th>
                    <td colspan="3">
                        <table class="table table-striped table-bordered">
                            @foreach($ticket->activeChildren('asc')->get() as $childTicket)
                                <tr>
                                    <td>
                                        <a href="{{ route('tickets.show', ['ticket' => $childTicket]) }}">
                                            {{ $childTicket->due_date->tz(config('app.timezone_display'))->format('d.m.Y H:i') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </table>
                    </td>
                </tr>
            @endif
        </table>

        <div class="content-block mt-4">
            <h3 class="fw-semibold fs-6 mb-2">{{__('Content')}}</h3>
            <div class="content-textarea border p-3 bg-light" style="min-height: 150px">
                {!! $ticket->getContent() !!}
            </div>
        </div>
    </div>
</div>