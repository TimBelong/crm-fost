@php use App\Models\Employees; @endphp
@php
    /**
     * @var Employees $employee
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
        <a href="{{ route('employees.update', compact('employee')) }}"
           class="menu-link px-3 fs-.7"
           data-client-id="{{ $employee->getId() }}">
            {{ __('Edit') }}
        </a>

        <a href="#" id="delete-employee-{{ $employee->getId() }}"
           data-record-id="{{ $employee->getId() }}"
           data-record-instance="{{ getClassName($employee::class) }}"
           data-dt-instance="employees-table"
           class="menu-link px-3 fs-.7 delete-record-btn">
            {{ __('Delete') }}
        </a>

        <a href="#"
           class="menu-link px-3"
           data-employee-id="{{ $employee->getId() }}"
           data-bs-toggle="modal" data-bs-target="#kt_modal_migrate_ticket"
           data-kt-action="update_row">
            {{ __('Migrate tickets') }}
        </a>
    </div>
    <!--end::Menu item-->
</div>
<!--end::Menu-->