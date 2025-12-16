@php
    use App\Enums\CalendarModes;use App\Enums\VisitTypes;use Carbon\Carbon;use Illuminate\Database\Eloquent\Collection;

    /**
     * @var Collection $shiftsByDay
     */
@endphp

<div class="mb-10 planning-system-layout" data-view-mode="{{ $viewMode }}">
    <div class="row">
        <div class="col-lg-3 pb-lg-0 pb-5">
            <div class="d-flex left-vertical-tabs h-100">
                <ul class="nav nav-pills flex-column vertical-nav mt-10" id="left-vert-tabs" role="tablist"
                    aria-orientation="vertical">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link vertical-text {{ $activeTab === 'tab-employees' ? 'active' : '' }}"
                           id="tab-employees-tab" data-bs-toggle="tab" href="#tab-employees" role="tab"
                           aria-controls="tab-employees"
                           aria-selected="{{ $activeTab === 'tab-employees' ? 'true' : 'false' }}"
                           wire:click="setActiveTab('tab-employees')">
                            {{ __('Employees') }}
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link vertical-text {{ $activeTab === 'tab-visits' ? 'active' : '' }}"
                           id="tab-visits-tab" data-bs-toggle="tab" href="#tab-visits" role="tab"
                           aria-controls="tab-visits"
                           aria-selected="{{ $activeTab === 'tab-visits' ? 'true' : 'false' }}"
                           wire:click="setActiveTab('tab-visits')">
                            {{ __('Visits') }}
                        </a>
                    </li>
                </ul>
                <div class="tab-content flex-grow-1" id="left-vert-tabsContent">
                    <div class="tab-pane fade {{ $activeTab === 'tab-employees' ? 'show active' : '' }}"
                         id="tab-employees" role="tabpanel" aria-labelledby="tab-employees-tab">
                        <div class="card card-flush employee-card-container">
                            <div class="card-header px-2 my-5 planning-system-card-header">
                                <h3 class="card-title align-items-start flex-column m-0 lh-sm">
                                    <span class="card-label fw-bold text-gray-800">{{ __('Employees') }}</span>
                                </h3>
                                <div class="card-toolbar">
                                    <button class="btn btn-sm btn-light-primary text-nowrap p-2 px-3 me-2 mt-0 mb-0"
                                            data-bs-toggle="modal"
                                            data-bs-target="#kt_modal_add_employee">
                                        <i class="fa-solid fa-user-plus p-0 fs-8"></i>
                                    </button>
                                    <div wire:loading wire:target="loadEmployees" class="me-2">
                                        <span class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </span>
                                    </div>
                                    <div class="form-check form-switch form-check-custom form-check-solid">
                                        <label id="supervisor-switch" class="supervisor-switch">
                                            <input class="form-check-input"
                                                   type="checkbox"
                                                   id="supervisorModeToggle"
                                                   wire:model.live="supervisorMode"/>
                                            <span class="slider round"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-2 employee-search-container">
                                <div class="my-5 position-relative">
                                    <input type="text"
                                           wire:model.live.debounce.300ms="employeeSearch"
                                           class="form-control form-control-sm"
                                           placeholder="{{ __('Search employee') }}">
                                    <div wire:loading wire:target="employeeSearch"
                                         class="position-absolute top-50 end-0 translate-middle-y me-3">
                                        <span class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="draggable-zone employee-dropzone pb-8 overflow-auto overflow-x-hidden">
                                    @foreach($employees as $employee)
                                        <div class="draggable employee-card mb-2 {{ !($this->isEmployeeAvailable($employee->getId())) ? 'employee-disabled' : '' }}"
                                             data-employee-id="{{ $employee->getId() }}"
                                             data-supervisor-id="{{ $employee->getId() }}"
                                             data-available="{{ $this->isEmployeeAvailable($employee->getId()) ? 'true' : 'false' }}">
                                            <div class="card {{ !($this->isEmployeeAvailable($employee->getId())) ? 'opacity-50' : '' }}">
                                                <div class="card-body p-2">
                                                    <div class="d-flex align-items-center">
                                                        <div class="flex-grow-1">
                                                            <span class="text-gray-800 fs-8 fw-bold d-block employee-name">
                                                               {{ $employee->getLastName() }} {{ $employee->getFirstName() }}
                                                            </span>
                                                            @if(!($this->isEmployeeAvailable($employee->getId())))
                                                                <span class="text-muted fs-9">{{ __('Already assigned') }}</span>
                                                            @endif
                                                        </div>
                                                        <div class="draggable-handle cursor-move px-2 {{ !($this->isEmployeeAvailable($employee->getId())) ? 'pe-none' : '' }}">
                                                            <i class="ki-duotone ki-abstract-14 fs-4">
                                                                <span class="path1"></span>
                                                                <span class="path2"></span>
                                                                <span class="path3"></span>
                                                                <span class="path4"></span>
                                                                <span class="path5"></span>
                                                            </i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade {{ $activeTab === 'tab-visits' ? 'show active' : '' }}" id="tab-visits"
                         role="tabpanel" aria-labelledby="tab-visits-tab">
                        <div class="card card-flush visit-card-container">
                            <div class="card-header px-2 my-5 planning-system-card-header">
                                <h3 class="card-title align-items-start flex-column m-0 lh-sm">
                                    <span class="card-label fw-bold text-gray-800">{{ __('Visits') }}</span>
                                </h3>
                                <div class="card-toolbar">
                                    <button class="btn btn-sm btn-light-primary text-nowrap p-2 px-3 me-2 mt-0 mb-0"
                                            data-bs-toggle="modal"
                                            data-bs-target="#kt_modal_add_visit">
                                        <i class="fa-solid fa-truck fs-8"></i>
                                        <i class="fa-solid fa-plus" style="font-size: 0.5rem;"></i>
                                    </button>
                                    <div wire:loading wire:target="loadVisits, onVisitTypeChange" class="me-2">
                                        <span class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-2 mt-5">
                                <div class="mb-3">
                                    <select class="form-select form-select-sm form-select-solid visit_type_select"
                                            data-control="select2"
                                            data-placeholder="{{ __('Select an option') }}"
                                            data-event-name="visit.change.visit_type"
                                            data-hide-search="true">
                                        <option></option>
                                        @foreach(VisitTypes::selectListData() as $type => $label)
                                            @if($this->visitType === $type)
                                                <option value="{{ $type }}" selected>
                                                    {{ __($label)  }}
                                                </option>
                                            @else
                                                <option value="{{ $type }}">
                                                    {{ __($label)  }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3 position-relative">
                                    <input type="text"
                                           wire:model.live.debounce.300ms="visitSearch"
                                           class="form-control form-control-sm"
                                           placeholder="{{ __('Search visit') }}">
                                    <div wire:loading wire:target="visitSearch"
                                         class="position-absolute top-50 end-0 translate-middle-y me-3">
                                        <span class="spinner-border spinner-border-sm text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex flex-column draggable-zone visit-dropzone overflow-auto overflow-x-hidden">
                                    @if(isset($visits) && count($visits) > 0)
                                        @foreach($visits as $visit)
                                            <div class="draggable visit-card mb-2 {{ ($visit->getType() === VisitTypes::REGULAR || $visit->getType() === VisitTypes::ACCIDENT) ? 'visit-regular' : 'visit-other' }}"
                                                 data-visit-id="{{ $visit->getId() }}"
                                                 data-visit-type="{{ $visit->getType() }}">
                                                <div class="card">
                                                    <div class="card-body p-2 visit-wrapper ">
                                                        <div class="d-flex align-items-center">
                                                            <div class="d-flex flex-column flex-grow-1">
                                                                <span class="text-gray-800 fs-8 fw-bold d-block visit-name">
                                                                    {{ $visit->clientBranch?->getLabel() }}
                                                                </span>
                                                                <span class="fs-8">
                                                                    {{ Carbon::parse($visit->getDate())->format('d.m.Y') }}
                                                                </span>
                                                                @if($visit->getType() === VisitTypes::REGULAR)
                                                                    @php
                                                                        $order = $visit->orders()->first();
                                                                    @endphp
                                                                    @if($order && $order->getNote())
                                                                        <div class="mt-1">
                                                                            <span class="badge badge-dark fw-bold">
                                                                            {{ $order->getNote() }}
                                                                        </span>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                            </div>
                                                            <div class="draggable-handle cursor-move px-2">
                                                                <i class="ki-duotone ki-abstract-14 fs-4">
                                                                    <span class="path1"></span>
                                                                    <span class="path2"></span>
                                                                    <span class="path3"></span>
                                                                    <span class="path4"></span>
                                                                    <span class="path5"></span>
                                                                </i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="text-center py-5 text-muted">
                                            {{ __('No visits available') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Visit Calendar -->
        <div class="col-lg-9 right-column">
            <div class="card card-flush">
                <div class="card-body pt-0">
                    <div class="table-responsive-horizontal">
                        <table class="table table-row-bordered table-row-gray-300 gy-7 planning-system-table">
                            <thead>
                            <tr class="fw-bold fs-6 text-gray-800 border-bottom-2 border-gray-200">
                                <th class="py-2 pt-4">{{__('Date')}}</th>
                                <th class="text-end py-2 pt-4">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <div wire:loading wire:target="setViewMode, loadVisits" class="me-2">
                                            <span class="spinner-border spinner-border-sm text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </span>
                                        </div>

                                        @if($viewMode === CalendarModes::DAY && $shiftsByDay->isNotEmpty())
                                            @if(!$confirmed)
                                                <button wire:click="confirm"
                                                        class="btn btn-sm btn-light-success text-nowrap p-2 px-3 me-2"
                                                        wire:loading.attr="disabled"
                                                        wire:target="confirm">
                                                    <span wire:loading.remove wire:target="confirm">
                                                        <i class="fas fa-check me-2 fs-7"></i>{{ __('Confirm') }}
                                                    </span>
                                                    <span wire:loading wire:target="confirm">
                                                        <span class="spinner-border spinner-border-sm me-2"
                                                              role="status"></span>
                                                        {{ __('Confirming...') }}
                                                    </span>
                                                </button>
                                            @else
                                                <button wire:click="generateInvoices"
                                                        class="btn btn-sm btn-light-primary text-nowrap p-2 px-3 me-2"
                                                        wire:loading.attr="disabled"
                                                        wire:target="generateInvoices">
                                                    <span wire:loading.remove wire:target="generateInvoices">
                                                        <i class="fas fa-file-invoice me-2 fs-7"></i>
                                                        {{ __('Generate invoices') }}
                                                    </span>
                                                    <span wire:loading wire:target="generateInvoices">
                                                        <span class="spinner-border spinner-border-sm me-2"
                                                              role="status"></span>
                                                        {{ __('Generating...') }}
                                                    </span>
                                                </button>
                                            @endif
                                        @endif

                                        <!-- Monthly Export Switcher -->
                                        <div class="d-flex align-items-center gap-1 me-2 border rounded p-1 bg-light">
                                            <button type="button" id="prevExportMonth" 
                                                    class="btn btn-icon btn-sm w-25px h-25px p-0 btn-light-primary"
                                                    title="{{ __('Previous month') }}">
                                                <i class="fas fa-chevron-left fs-7"></i>
                                            </button>
                                            
                                            <span id="exportDateDisplay" class="fs-7 fw-bold text-gray-900 px-2 text-nowrap" 
                                                  style="min-width: 120px; text-align: center;">
                                                {{ __('September') }} {{ Carbon::now()->year }}
                                            </span>
                                            
                                            <button type="button" id="nextExportMonth" 
                                                    class="btn btn-icon btn-sm w-25px h-25px p-0 btn-light-primary"
                                                    title="{{ __('Next month') }}">
                                                <i class="fas fa-chevron-right fs-7"></i>
                                            </button>
                                            
                                            <button type="button" id="generateExportBtn" 
                                                    class="btn btn-sm btn-info text-nowrap p-2 px-3 ms-1"
                                                    title="{{ __('Generate monthly orders export') }}">
                                                <span class="fas fa-file-excel fs-7"></span>
                                            </button>
                                        </div>
                                        
                                        <input type="hidden" id="exportMonth" value="9">
                                        <input type="hidden" id="exportYear" value="2025">

                                        <span class="fs-6 fw-bold text-gray-900 alignt me-2">
                                            @if($viewMode === CalendarModes::DAY)
                                                {{ Carbon::parse($currentDate)->copy()->addDay()->format('d.m.Y') }}
                                            @else
                                                {{ __($this->getCurrentMonth()) }} {{ Carbon::parse($currentDate)->year }}
                                            @endif
                                        </span>

                                        <div class="btn-group gap-1" role="group">
                                            <button type="button"
                                                    wire:click="setViewMode('{{ CalendarModes::MONTH }}')"
                                                    class="btn btn-icon btn-sm w-25px h-25px p-0 {{ $viewMode === CalendarModes::MONTH ? 'btn-primary' : 'btn-light-primary' }}"
                                                    title="{{ __('Calendar view') }}">
                                                <span class="fas fa-calendar-alt fs-7"></span>
                                            </button>
                                            <button type="button"
                                                    wire:click="setViewMode('{{ CalendarModes::DAY }}')"
                                                    class="btn btn-icon btn-sm w-25px h-25px p-0 {{ $viewMode === CalendarModes::DAY ? 'btn-primary' : 'btn-light-primary' }}"
                                                    title="{{ __('Two days view') }}">
                                                <span class="fas fa-calendar-day fs-7"></span>
                                            </button>
                                        </div>

                                        <button wire:click="previousMonth"
                                                class="btn btn-icon btn-sm w-25px h-25px p-0 btn-light-primary planning-control-button"
                                                wire:loading.attr="disabled"
                                                wire:target="previousMonth">
                                                <span wire:loading.remove wire:target="previousMonth">
                                                    <i class="fas fa-chevron-left fs-7"></i>
                                                </span>
                                            <span wire:loading wire:target="previousMonth">
                                                    <span class="spinner-border spinner-border-sm" role="status"></span>
                                                </span>
                                        </button>

                                        <button wire:click="nextMonth"
                                                class="btn btn-icon btn-sm w-25px h-25px p-0 btn-light-primary planning-control-button"
                                                wire:loading.attr="disabled"
                                                wire:target="nextMonth">
                                                <span wire:loading.remove wire:target="nextMonth">
                                                    <span class="fas fa-chevron-right fs-7"></span>
                                                </span>
                                            <span wire:loading wire:target="nextMonth">
                                                    <span class="spinner-border spinner-border-sm" role="status"></span>
                                                </span>
                                        </button>
                                    </div>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($monthDays as $row)
                                <tr>
                                    <td class="ps-9">
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50px w-100">
                                                <div class="symbol-label bg-light-info px-5 w-100">
                                                    <div class="d-flex flex-column">
                                                        @if($viewMode === CalendarModes::DAY)
                                                            @php
                                                                $date = Carbon::parse($row);
                                                            @endphp
                                                            <span class="text-info fw-bold fs-8">{{ $date->format('d.m') }}</span>
                                                            <span class="text-gray-500 fw-semibold fs-8">{{ $date->year }}</span>
                                                        @else
                                                            @php
                                                                $parsedCurrentDate = Carbon::parse($currentDate);
                                                            @endphp
                                                            <span class="text-info fw-bold fs-8">{{ str_pad($row, 2, '0', STR_PAD_LEFT) }}.{{ str_pad($parsedCurrentDate->month, 2, '0', STR_PAD_LEFT) }}</span>
                                                            <span class="text-gray-500 fw-semibold fs-8">
                                                                {{ __($parsedCurrentDate->copy()->day($row)->format('l')) }}
                                                            </span>
                                                            <span class="text-gray-500 fw-semibold fs-8">{{ $parsedCurrentDate->year }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3 create-shift-block"
                                             @if($viewMode === CalendarModes::DAY) data-date="{{ $row }}"
                                             @else data-date="{{ Carbon::parse($currentDate)->copy()->day($row)->format('Y-m-d') }}"
                                                @endif>
                                            <div class="create-shift-card draggable-zone border border-dashed border-gray-300 rounded d-flex align-items-center justify-content-center p-3 position-relative">
                                                <div class="create-shift-loading-spinner position-absolute top-0 end-0 m-2 d-none">
                                                    <span class="spinner-border spinner-border-sm text-primary"
                                                          role="status">
                                                        <span class="visually-hidden">Loading...</span>
                                                    </span>
                                                </div>
                                                <div class="text-muted fs-9 text-center"><span
                                                            class="fa-solid fa-plus"></span></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-5 position-relative"
                                        @if($viewMode === CalendarModes::DAY)
                                            data-date="{{ $row }}"
                                        @else
                                            data-date="{{ Carbon::parse($currentDate)->copy()->day($row)->format('Y-m-d') }}"
                                            @endif
                                    >
                                        <div class="all-shifts-container">
                                            <div class="shift-cell-wrapper">
                                                <div class="shift-type-container pt-0"
                                                     @if($viewMode === CalendarModes::DAY)
                                                         data-date="{{ $row }}"
                                                     @else
                                                         data-date="{{ Carbon::parse($currentDate)->copy()->day($row)->format('Y-m-d') }}"
                                                        @endif
                                                >
                                                    @if($viewMode === CalendarModes::DAY)
                                                        @php
                                                            $dayNumber = Carbon::parse($row)->day;
                                                        @endphp
                                                        @foreach($shiftsByDay->get($dayNumber, collect()) as $index => $shift)
                                                            <div class="col draggable-zone shift-card"
                                                                 data-shift-id="{{ $shift->getId() }}"
                                                                 wire:key="{{ $shift->getId() }}-{{ $index }}">
                                                                <div class="shift-card-wrapper">
                                                                    @include('pages.planning-system.livewire._partials.shift-block', ['shift' => $shift])
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        @foreach($shiftsByDay->get($row, collect()) as $index => $shift)
                                                            <div class="col draggable-zone shift-card"
                                                                 data-shift-id="{{ $shift->getId() }}"
                                                                 wire:key="{{ $shift->getId() }}-{{ $index }}">
                                                                <div class="shift-card-wrapper">
                                                                    @include('pages.planning-system.livewire._partials.shift-block', ['shift' => $shift])
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const exportBtn = document.getElementById('generateExportBtn');
        const monthInput = document.getElementById('exportMonth');
        const yearInput = document.getElementById('exportYear');
        const dateDisplay = document.getElementById('exportDateDisplay');
        const prevBtn = document.getElementById('prevExportMonth');
        const nextBtn = document.getElementById('nextExportMonth');
        
        const monthNames = [
            '{{ __("January") }}', '{{ __("February") }}', '{{ __("March") }}', '{{ __("April") }}',
            '{{ __("May") }}', '{{ __("June") }}', '{{ __("July") }}', '{{ __("August") }}',
            '{{ __("September") }}', '{{ __("October") }}', '{{ __("November") }}', '{{ __("December") }}'
        ];
        
        function updateDisplay() {
            const month = parseInt(monthInput.value);
            const year = parseInt(yearInput.value);
            dateDisplay.textContent = monthNames[month - 1] + ' ' + year;
        }
        
        function changeMonth(delta) {
            let month = parseInt(monthInput.value);
            let year = parseInt(yearInput.value);
            
            month += delta;
            
            if (month > 12) {
                month = 1;
                year++;
            } else if (month < 1) {
                month = 12;
                year--;
            }
            
            // Keep year within bounds
            if (year < 2020) year = 2020;
            if (year > 2030) year = 2030;
            
            monthInput.value = month;
            yearInput.value = year;
            updateDisplay();
        }
        
        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                changeMonth(-1);
            });
        }
        
        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                changeMonth(1);
            });
        }
        
        if (exportBtn) {
            exportBtn.addEventListener('click', function() {
                const month = monthInput.value;
                const year = yearInput.value;
                
                // Build the export URL with query parameters
                const exportUrl = '{{ route("planning-system.export.monthly") }}' + 
                                `?month=${month}&year=${year}`;
                
                // Open in new tab to download
                window.open(exportUrl, '_blank');
            });
        }
    });
</script>
@endpush