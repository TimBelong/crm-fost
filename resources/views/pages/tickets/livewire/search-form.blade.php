@php use App\Livewire\Tickets\SearchTickets; use App\Enums\TicketPriorities; use App\Enums\TicketStatuses; @endphp

@php
    /**
     * @var SearchTickets $this
     */
@endphp
<div class="card shadow-sm mb-10" wire:ignore.self>
    <div class="card-body">
        <form id="search-form" action="#" wire:submit="search">
            @csrf
            <div class="row">
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="orderNumber" class="fw-semibold fs-6 mb-2">
                            {{ __('Subject') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               name="title"
                               wire:model="title"
                               value="{{$this->getTitle()}}">
                        <!--end::Input-->
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="search_department_select" class="fw-semibold fs-6 mb-2">
                            {{ __('Department') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <select id='search_department_select'
                                class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                data-control="select2"
                                data-route="{{ route('departments.list') }}"
                                data-placeholder="{{__('Select a department')}}"
                                data-event-name="tickets.search.change.department"
                                name="department_id"
                                wire:model="department_id"
                                data-hide-search="true">
                            @if($this->getDepartmentId())
                                <option value="{{$this->getDepartmentId()}}" selected="selected">
                                    {{ $this->getDepartmentName() }}
                                </option>
                            @else
                                <option></option>
                            @endif
                        </select>
                        <!--end::Input-->
                    </div>
                </div>
                @if ($this->closedTickets === false)
                    <div class="col-3 mb-5">
                        <div class="form-group">
                            <!--begin::Label-->
                            <label for="search_status_select" class="fw-semibold fs-6 mb-2">
                                {{ __('Status') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='search_status_select'
                                    class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                    data-control="select2"
                                    data-placeholder="{{__('Select a status')}}"
                                    data-event-name="tickets.search.change.status"
                                    name="status"
                                    wire:model="status"
                                    data-hide-search="true">
                                @foreach(TicketStatuses::listData() as $status => $label)
                                    <option></option>
                                    @if ($status !== TicketStatuses::CLOSED)
                                        @if($this->getStatus() === $status)
                                            <option value="{{ $status }}" selected>
                                                {{ __($label)  }}
                                            </option>
                                        @else
                                            <option value="{{ $status }}">
                                                {{ __($label)  }}
                                            </option>
                                        @endif
                                    @endif
                                @endforeach
                            </select>
                            <!--end::Input-->
                        </div>
                    </div>
                @endif
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="search_status_select" class="fw-semibold fs-6 mb-2">
                            {{ __('Priority') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <select id='search_priority_select'
                                class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                data-control="select2"
                                data-placeholder="{{__('Select a priority')}}"
                                data-event-name="tickets.search.change.priority"
                                name="priority"
                                wire:model="priority"
                                data-hide-search="true">
                            @foreach(TicketPriorities::listData() as $priority => $label)
                                <option></option>
                                @if($this->getPriority() === $priority)
                                    <option value="{{ $priority }}" selected>
                                        {{ __($label)  }}
                                    </option>
                                @else
                                    <option value="{{ $priority }}">
                                        {{ __($label)  }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <!--end::Input-->
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="search_assignee_select" class="fw-semibold fs-6 mb-2">
                            {{ __('Created By') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <select class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                data-control="select2"
                                data-route="{{ route('employees.list') }}"
                                data-placeholder="{{__('Select')}}"
                                data-event-name="tickets.search.change.created_by"
                                name="created_by_id"
                                wire:model="created_by_id"
                                data-hide-search="true">
                            @if($this->getCreatedById())
                                <option value="{{$this->getCreatedById()}}" selected="selected">
                                    {{ $this->createdBy?->getFullName() }}
                                </option>
                            @else
                                <option></option>
                            @endif
                        </select>
                        <!--end::Input-->
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="search_assignee_select" class="fw-semibold fs-6 mb-2">
                            {{ __('Assigned To') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <select id='search_assignee_select'
                                class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                data-control="select2"
                                data-route="{{ route('tickets.assignees.list') }}"
                                data-placeholder="{{__('Select a assignee')}}"
                                data-event-name="tickets.search.change.assignee"
                                name="assignee_id"
                                wire:model="assignee_id"
                                data-hide-search="true">
                            @if($this->getAssigneeId())
                                <option value="{{$this->getAssigneeId()}}" selected="selected">
                                    {{ $this->assignee?->getFullName() }}
                                </option>
                            @else
                                <option></option>
                            @endif
                        </select>
                        <!--end::Input-->
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="due_date_range" class="fw-semibold fs-6 mb-2">
                            {{__('Due date (From - To)')}}
                        </label>
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="due_date_range"
                               name="due_date_range"
                               data-plugin="flatpickr"
                               data-control="daterange-picker"
                               data-saved-date-from="{{rangeDateFrom($this->getDueDateRange())}}"
                               data-saved-date-to="{{rangeDateTo($this->getDueDateRange())}}"
                               data-change-event-name="tickets.search.change.due-date-range"
                               wire:model="due_date_range"
                               value="{{$this->getDueDateRange()}}">
                    </div>
                </div>

                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="created_at_daterange" class="fw-semibold fs-6 mb-2">
                            {{__('Created at (From - To)')}}
                        </label>
                        <input id="created_at_daterange"
                               type="text"
                               class="form-control form-control-sm form-control-solid daterange-picker"
                               data-plugin="flatpickr"
                               data-control="daterange-picker"
                               data-saved-date-from="{{rangeDateFrom($this->getCreatedAtDateRange())}}"
                               data-saved-date-to="{{rangeDateTo($this->getCreatedAtDateRange())}}"
                               data-change-event-name="tickets.search.change.created_at-range"
                               name="created_at_date_range"
                               wire:model="created_at_date_range"
                               value="{{$this->getCreatedAtDateRange()}}">
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="mx-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label" wire:loading.remove wire:target="search">
                                {{__('Search')}}
                            </span>
                            <span class="indicator-progress" wire:loading wire:target="search">
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                    </button>
                    &nbsp;&nbsp;
                    <button class="btn btn-sm btn-secondary m-btn m-btn--icon" wire:click="resetForm">
                        <span>
                            <span>
                                {{ __('Reset') }}
                            </span>
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@push('scripts')
    <script>
        document.addEventListener('livewire:init', function () {
            Livewire.on('tickets.search', () => {
                window.LaravelDataTables['tickets-table'].ajax.reload();
            });

            Livewire.on('tickets.reset', () => {
                resetFormValues('#search-form');
                window.LaravelDataTables['tickets-table'].ajax.reload();
            });
        });
    </script>
@endpush
