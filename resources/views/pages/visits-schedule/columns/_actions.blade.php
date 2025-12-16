@php use App\Models\VisitsSchedule; @endphp
@php
    /**
     * @var VisitsSchedule $visitsSchedule
     */
@endphp

<a href="#" class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm" data-kt-menu-trigger="click"
   data-kt-menu-placement="bottom-end">
    {{ __('Actions') }}
    <i class="ki-duotone ki-down fs-5 ms-1"></i>
</a>
<!--begin::Menu-->
<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
     data-kt-menu="true">
    <!--begin::Menu item-->
    <div class="menu-item px-3">
        <a href="#"
           class="menu-link px-3"
           data-visit-id="{{ $visitsSchedule->getId() }}"
           data-bs-toggle="modal" data-bs-target="#kt_modal_update_visit"
           data-kt-action="update_row">
            {{ __('Edit') }}
        </a>
        <a href="{{ route('visits-schedule.show', ['visitId' => $visitsSchedule->id]) }}"
           data-record-id="{{ $visitsSchedule->getId() }}"
           class="menu-link px-3">{{ __('View') }}
        </a>
        <a href="#" id="delete-visit-{{ $visitsSchedule->getId() }}"
           data-record-id="{{ $visitsSchedule->getId() }}"
           data-record-instance="{{ getClassName($visitsSchedule::class) }}"
           data-dt-instance="visits-schedule-table"
           class="menu-link px-3 fs-.7 delete-record-btn">
            {{ __('Delete') }}
        </a>
    </div>
    <!--end::Menu item-->
</div>
<!--end::Menu-->