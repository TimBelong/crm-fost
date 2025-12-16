@php
    use App\Models\Shift;
    /**
     * @var Shift $shift
     */
@endphp

<div class="card bg-light h-100 shift-card-container position-relative" data-current-shift-id="{{ $shift->getId() }}">
    <div class="shift-loading-spinner position-absolute top-0 end-0 m-2 d-none">
        <span class="spinner-border spinner-border-sm text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </span>
    </div>

    <div class="card-body p-2 shift-card-grid">
        <!-- Supervisor (row 1 - auto height) -->
        <div class="row align-items-center mb-2">
            <div class="col-auto">
                <div class="d-flex align-items-center">
                    <i class="ki-duotone ki-user fs-9 {{ $shift->supervisor ? 'text-primary' : 'text-muted' }} me-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                    <span class="badge {{ $shift->supervisor ? 'badge-light-primary' : 'badge-light' }} fs-9 fw-semibold">
                {{ $shift->supervisor ? $shift->supervisor->getFullName() : __('Not assigned') }}
            </span>
                </div>
            </div>
            @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                <div class="col-auto ps-2">
                    <a href="{{ route('attendance.manage', ['shiftId' => $shift->getId()]) }}"
                       target="_blank"
                       class="btn btn-sm btn-icon btn-light-primary me-1" title="{{ __('Manage attendance') }}"
                       style="width: 24px; height: 24px;">
                        <span class="fas fa-tasks fs-9 p-0"></span>
                    </a>
                    <button class="btn btn-icon btn-sm btn-light-primary me-1" data-shift-id="{{ $shift->getId() }}"
                            data-bs-toggle="modal" data-bs-target="#kt_modal_extend_visits"
                            style="width: 24px; height: 24px;">
                        <span class="fas fa-redo fs-9 p-0"></span>
                    </button>
                    <button class="no-drag btn btn-sm btn-icon btn-active-light-danger remove-shift-btn"
                            data-shift-id="{{ $shift->getId() }}" title="{{ __('Remove shift') }}"
                            style="width: 24px; height: 24px;">
                        <span class="fas fa-trash fs-9 p-0 text-danger"></span>
                    </button>
                </div>
            @endif
        </div>


        <div class="shift-visits-section">
            @if($shift->visits->count() > 0)
                <div class="border-start border-2 border-primary ps-2 shift-visits-container"
                     data-shift-id="{{ $shift->getId() }}">
                    @foreach($shift->visits as $visit)
                        <div class="mb-1 shift-visit-item position-relative" data-visit-id="{{ $visit->getId() }}"
                             data-current-visit-id="{{ $visit->getId() }}" data-visit-type="{{ $visit->getType() }}">
                            <div class="d-flex align-items-center">
                                <div class="shift-visit-handle cursor-move me-2">
                                    <i class="ki-duotone ki-abstract-14 fs-9">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                    </i>
                                </div>
                                <a href="{{ route('visits-schedule.show', ['visitId' => $visit->getId()]) }}"
                                   class="text-dark text-hover-primary fs-9 fw-semibold text-decoration-none"
                                   style="width: 80%">
                                    {{ $visit->clientBranch->getLabel() }}
                                </a>
                                @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                                    <button class="btn btn-sm btn-icon btn-active-light-danger p-0 ms-1 remove-visit-btn"
                                            data-shift-id="{{ $shift->getId() }}" data-visit-id="{{ $visit->getId() }}"
                                            title="{{ __('Remove visit') }}" style="width: 15px; height: 15px;">
                                        <i class="ki-duotone ki-cross fs-8 text-danger">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="shift-visits-container position-relative h-100 width-100"
                     data-shift-id="{{ $shift->getId() }}"
                     style="width: 100%; height: 100%;">
                    <div class="position-absolute top-50 start-50 translate-middle text-center no-drag">
                        <span class="text-muted fs-9">{{ __('No visits') }}</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Separator (row 3 - 1px) -->
        <div class="border-bottom"></div>

        <!-- Employees (row 4 - remaining space) -->
        <div class="shift-employees-section pt-2">
            @if($shift->shiftAttendance->count() > 1)
                <div class="shift_section">
                    @foreach($shift->shiftAttendance as $attendance)
                        @if($attendance->employee && $attendance->employee->getId() !== $shift->getSupervisorId())
                            <div class="d-flex align-items-center justify-content-between py-1">
                                <span class="fs-9 text-dark-800">{{ $attendance->employee->getFullName() }}</span>
                                @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                                    <button class="no-drag btn btn-sm btn-icon btn-active-light-danger p-0 ms-1 remove-employee-btn"
                                            data-shift-id="{{ $shift->getId() }}"
                                            data-employee-id="{{ $attendance->employee->getId() }}"
                                            title="{{ __('Remove employee') }}" style="width: 20px; height: 20px;">
                                        <i class="ki-duotone ki-cross fs-8 text-danger">
                                            <span class="path1"></span>
                                            <span class="path2"></span>
                                        </i>
                                    </button>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="text-center py-2 shift_section">
                    <span class="text-muted fs-9">{{ __('No employees') }}</span>
                </div>
            @endif
        </div>

        <div class="border-bottom"></div>

        <div class="row g-2 mb-2 mt-2">
            <div class="col-6">
                <label class="form-label text-muted fw-semibold fs-8 mb-1">{{ __('Visit time') }}</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white ps-1 pe-0 mh-25">
                        <i class="ki-duotone ki-time fs-6 text-primary p-0">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </span>
                    <input type="time" class="text-center form-control form-control-sm border-start-0 custom-time-input py-0 mh-25"
                           value="{{ $shift->getVisitTime() }}"
                           wire:change="onVisitTimeChange({{ $shift->getId() }}, $event.target.value)">
                </div>
            </div>
            <div class="col-6">
                <label class="form-label text-muted fw-semibold fs-8 mb-1">{{ __('Work start') }}</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white ps-1 pe-0 py-0 mh-25">
                        <i class="ki-duotone ki-time fs-6 text-primary p-0">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </span>
                    <input type="time" class="text-center form-control form-control-sm border-start-0 custom-time-input py-0 mh-25"
                           value="{{ $shift->getWorkStartTime() }}"
                           wire:change="onWorkStartTimeChange({{ $shift->getId() }}, $event.target.value)">
                </div>
            </div>
        </div>

        <div class="input-group input-group-sm">
            <span class="input-group-text bg-white h-25 ps-1 pe-0 py-1 mh-25">
                <i class="ki-duotone ki-geolocation fs-6 text-primary p-0">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
            </span>
            <input type="text" class="form-control form-control-sm border-start-0 py-0 mh-25"
                   placeholder="{{ __('Enter meeting location...') }}" value="{{ $shift->getMeetingPoint() }}"
                   wire:change="onMeetingPointChange({{ $shift->getId() }}, $event.target.value)">
        </div>

        <!-- Discount Toggle -->
        <div class="d-flex align-items-center justify-content-between mt-1 px-1 py-1 bg-light-success rounded">
            <div class="d-flex align-items-center">
                <i class="ki-duotone ki-discount fs-8 text-success me-1">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <span class="fs-8 fw-semibold text-dark">{{ __('Transport discount') }}</span>
            </div>
            <div class="form-check form-switch form-check-custom form-check-solid form-switch-sm">
                <input class="form-check-input form-check-input-sm" type="checkbox" 
                       {{ $shift->getHasDiscount() ? 'checked' : '' }}
                       wire:change="onDiscountChange({{ $shift->getId() }}, $event.target.checked)"
                       style="width: 24px; height: 14px;">
            </div>
        </div>

    </div>
</div>