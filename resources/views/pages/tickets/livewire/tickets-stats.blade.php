@php use App\Livewire\Tickets\TicketsStats; use App\Enums\TicketStatuses; @endphp

@php
    /**
     * @var TicketsStats $this
     */
@endphp

<div class="col mb-5">
    <div class="card shadow-sm mb-10" wire:ignore.self>
        <div class="card-body">
            <form id="search-form" action="#" wire:submit="search">
                @csrf
                <div class="row">
                    <div class="col-3 mb-5">
                        <div class="form-group">
                            <!--begin::Label-->
                            <label for="stats_company_select" class="fw-semibold fs-6 mb-2">
                                {{ __('Company') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='stats_company_select'
                                    class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                    data-control="select2"
                                    data-route="{{ route('companies.list') }}"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-event-name="tickets.stats.change.company"
                                    name="company_id"
                                    wire:model="company_id"
                                    data-hide-search="true">
                                @if($this->getCompanyId() !== null)
                                    <option value="{{$this->getCompanyId()}}" selected="selected">
                                        {{ $this->company?->getName() }}
                                    </option>
                                @else
                                    <option value="0" {{ $this->getCompanyId() === null ? 'selected' : '' }}>
                                        {{ __('All') }}
                                    </option>
                                @endif
                            </select>
                            <!--end::Input-->
                        </div>
                    </div>

                    <div class="col-3 mb-5">
                        <div class="form-group">
                            <!--begin::Label-->
                            <label for="stats_creator_select" class="fw-semibold fs-6 mb-2">
                                {{ __('Creator') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='stats_creator_select'
                                    class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                    data-control="select2"
                                    data-route="{{ route('employees.list') }}"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-event-name="tickets.stats.change.creator"
                                    name="employee_id"
                                    wire:model="employee_id"
                                    data-hide-search="true">
                                @if($this->getEmployeeId())
                                    <option value="{{$this->getEmployeeId()}}" selected="selected">
                                        {{ $this->employee?->getFullName() }}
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
                            <label for="stats_supervisor_select" class="fw-semibold fs-6 mb-2">
                                {{ __('Supervisor') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='stats_supervisor_select'
                                    class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                    data-control="select2"
                                    data-route="{{ route('employees.list') }}"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-event-name="tickets.stats.change.supervisor"
                                    name="supervisor_id"
                                    wire:model="supervisor_id"
                                    data-hide-search="true">
                                @if($this->getSupervisorId())
                                    <option value="{{$this->getSupervisorId()}}" selected="selected">
                                        {{ $this->supervisor?->getFullName() }}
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
                            <label for="stats_assignee_select" class="fw-semibold fs-6 mb-2">
                                {{ __('Assignees') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='stats_assignee_select'
                                    class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                    data-control="select2"
                                    data-route="{{ route('tickets.assignees.list') }}"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-event-name="tickets.stats.change.assignee"
                                    name="assignee_id"
                                    wire:model="assignee_id"
                                    data-hide-search="true">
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
                            <!--begin::Label-->
                            <label for="stats_department_select" class="fw-semibold fs-6 mb-2">
                                {{ __('Department') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='stats_department_select'
                                    class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                    data-control="select2"
                                    data-route="{{ route('departments.list') }}"
                                    data-placeholder="{{__('Select a department')}}"
                                    data-event-name="tickets.stats.change.department"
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

                    <div class="col-3 mb-5">
                        <div class="form-group">
                            <!--begin::Label-->
                            <label for="stat_status_select" class="fw-semibold fs-6 mb-2">
                                {{ __('Status') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='stat_status_select'
                                    class="form-control form-select form-select-sm form-control-sm form-select-solid"
                                    data-control="select2"
                                    data-placeholder="{{__('Select a status')}}"
                                    data-event-name="tickets.stats.change.status"
                                    name="status"
                                    wire:model="status"
                                    data-hide-search="true">
                                @foreach(TicketStatuses::listData() as $status => $label)
                                    <option></option>
                                    @if($this->getStatus() === $status)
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
                            <!--end::Input-->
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


    <div class="row gy-5 gx-xl-10 justify-content-between">
        <!--begin::Col - Total tickets-->
        <div class="col-sm-6 col-xl-2 mb-xl-10">
            <a href="{{ route('tickets.index')}}" class="text-decoration-none">
                <div class="card h-lg-100 shadow-sm hover-elevate-up overflow-hidden position-relative">
                    <span class="position-absolute top-0 start-0 w-3px h-100 bg-secondary rounded-start"></span>
                    <div class="card-body p-4">
                        <div class="mb-2">
                <span class="svg-icon svg-icon-2x">
                    <i class="bi bi-ticket-perforated-fill text-dark opacity-75 fs-2"></i>
                </span>
                        </div>
                        <!--begin::Number-->
                        <div class="d-flex align-items-center mb-1">
                            <div class="fs-2 fw-bolder counted" data-kt-countup="true" data-kt-countup-value="4500"
                                 data-kt-countup-prefix="$" data-kt-initialized="1">
                                {{ $totalTickets }}
                            </div>
                        </div>
                        <!--end::Number-->
                        <!--begin::Label-->
                        <div class="fw-semibold fs-6 text-gray-600">
                            {{ __('Total tickets') }}
                        </div>
                        <!--end::Label-->
                    </div>
                    <div class="position-absolute bottom-0 start-0 end-0 h-2px bg-light"></div>
                </div>
            </a>
        </div>
        <!--end::Col-->

        <!--begin::Col - Open tickets-->
        <div class="col-sm-6 col-xl-2 mb-xl-10">
            <a href="{{ route('tickets.index', ['status' => TicketStatuses::OPEN]) }}" class="text-decoration-none">
                <div class="card h-lg-100 shadow-sm hover-elevate-up overflow-hidden position-relative">
                    <span class="position-absolute top-0 start-0 w-3px h-100 bg-primary rounded-start"></span>
                    <div class="card-body p-4">
                        <div class="mb-2">
                <span class="svg-icon svg-icon-primary svg-icon-2x">
                    <i class="bi bi-envelope-paper-fill text-primary opacity-75 fs-2"></i>
                </span>
                        </div>
                        <!--begin::Number-->
                        <div class="d-flex align-items-center mb-1">
                            <div class="fs-2 fw-bolder counted" data-kt-countup="true" data-kt-countup-value="4500"
                                 data-kt-countup-prefix="$" data-kt-initialized="1">
                                {{ $openTickets }}
                            </div>
                        </div>
                        <!--end::Number-->
                        <!--begin::Label-->
                        <div class="fw-semibold fs-6 text-gray-600">
                            {{ __('Open tickets') }}
                        </div>
                        <!--end::Label-->
                    </div>
                    <div class="position-absolute bottom-0 start-0 end-0 h-2px bg-light"></div>
                </div>
            </a>
        </div>
        <!--end::Col-->

        <!--begin::Col - In Progress tickets-->
        <div class="col-sm-6 col-xl-2 mb-xl-10">
            <a href="{{ route('tickets.index', ['status' => TicketStatuses::IN_PROGRESS]) }}" class="text-decoration-none">
                <div class="card h-lg-100 shadow-sm hover-elevate-up overflow-hidden position-relative">
                    <span class="position-absolute top-0 start-0 w-3px h-100 bg-warning rounded-start"></span>
                    <div class="card-body p-4">
                        <div class="mb-2">
                <span class="svg-icon svg-icon-warning svg-icon-2x">
                    <i class="bi bi-hourglass-split text-warning opacity-75 fs-2"></i>
                </span>
                        </div>
                        <!--begin::Number-->
                        <div class="d-flex align-items-center mb-1">
                            <div class="fs-2 fw-bolder counted" data-kt-countup="true" data-kt-countup-value="4500"
                                 data-kt-countup-prefix="$" data-kt-initialized="1">
                                {{ $inProgressTickets }}
                            </div>
                        </div>
                        <!--end::Number-->
                        <!--begin::Label-->
                        <div class="fw-semibold fs-6 text-gray-600">
                            {{ __('Tickets in progress') }}
                        </div>
                        <!--end::Label-->
                    </div>
                    <div class="position-absolute bottom-0 start-0 end-0 h-2px bg-light"></div>
                </div>
            </a>
        </div>
        <!--end::Col-->

        <!--begin::Col - Resolved tickets-->
        <div class="col-sm-6 col-xl-2 mb-xl-10">
            <a href="{{ route('tickets.index', ['status' => TicketStatuses::RESOLVED]) }}" class="text-decoration-none">
                <div class="card h-lg-100 shadow-sm hover-elevate-up overflow-hidden position-relative">
                    <span class="position-absolute top-0 start-0 w-3px h-100 bg-success rounded-start"></span>
                    <div class="card-body p-4">
                        <div class="mb-2">
                <span class="svg-icon svg-icon-success svg-icon-2x">
                    <i class="bi bi-check-circle-fill text-success opacity-75 fs-2"></i>
                </span>
                        </div>
                        <!--begin::Number-->
                        <div class="d-flex align-items-center mb-1">
                            <div class="fs-2 fw-bolder counted" data-kt-countup="true" data-kt-countup-value="4500"
                                 data-kt-countup-prefix="$" data-kt-initialized="1">
                                {{ $resolvedTickets }}
                            </div>
                        </div>
                        <!--end::Number-->
                        <!--begin::Label-->
                        <div class="fw-semibold fs-6 text-gray-600">
                            {{ __('Resolved tickets') }}
                        </div>
                        <!--end::Label-->
                    </div>
                    <div class="position-absolute bottom-0 start-0 end-0 h-2px bg-light"></div>
                </div>
            </a>
        </div>
        <!--end::Col-->

        <!--begin::Col - Closed tickets-->
        <div class="col-sm-6 col-xl-2 mb-xl-10">
            <a href="{{ route('tickets.closed') }}" class="text-decoration-none">
                <div class="card h-lg-100 shadow-sm hover-elevate-up overflow-hidden position-relative">
                    <span class="position-absolute top-0 start-0 w-3px h-100 bg-secondary rounded-start"></span>
                    <div class="card-body p-4">
                        <div class="mb-2">
                <span class="svg-icon svg-icon-dark svg-icon-2x">
                    <i class="bi bi-archive-fill text-dark opacity-75 fs-2"></i>
                </span>
                        </div>
                        <!--begin::Number-->
                        <div class="d-flex align-items-center mb-1">
                            <div class="fs-2 fw-bolder counted" data-kt-countup="true" data-kt-countup-value="4500"
                                 data-kt-countup-prefix="$" data-kt-initialized="1">
                                {{ $closedTickets }}
                            </div>
                        </div>
                        <!--end::Number-->
                        <!--begin::Label-->
                        <div class="fw-semibold fs-6 text-gray-600">
                            {{ __('Closed Tickets') }}
                        </div>
                        <!--end::Label-->
                    </div>
                    <div class="position-absolute bottom-0 start-0 end-0 h-2px bg-light"></div>
                </div>
            </a>
        </div>
        <!--end::Col-->

        <!--begin::Col - Expired tickets-->
        <div class="col-sm-6 col-xl-2 mb-xl-10">
            <a href="{{ route('tickets.index', ['status' => 'expired']) }}" class="text-decoration-none">
                <div class="card h-lg-100 shadow-sm hover-elevate-up overflow-hidden position-relative">
                    <span class="position-absolute top-0 start-0 w-3px h-100 bg-danger rounded-start"></span>
                    <div class="card-body p-4">
                        <div class="mb-2">
                <span class="svg-icon svg-icon-danger svg-icon-2x">
                    <i class="bi bi-exclamation-triangle-fill text-danger opacity-75 fs-2"></i>
                </span>
                        </div>
                        <!--begin::Number-->
                        <div class="d-flex align-items-center mb-1">
                            <div class="fs-2 fw-bolder counted" data-kt-countup="true" data-kt-countup-value="4500"
                                 data-kt-countup-prefix="$" data-kt-initialized="1">
                                {{ $expiredTickets }}
                            </div>
                        </div>
                        <!--end::Number-->
                        <!--begin::Label-->
                        <div class="fw-semibold fs-6 text-gray-600">
                            {{ __('Expired tickets') }}
                        </div>
                        <!--end::Label-->
                    </div>
                    <div class="position-absolute bottom-0 start-0 end-0 h-2px bg-light"></div>
                </div>
            </a>
        </div>

        <!--end::Col-->
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:init', function () {
            Livewire.on('tickets.stats.reset', () => {
                resetFormValues('#search-form');
            });
        });
    </script>
@endpush