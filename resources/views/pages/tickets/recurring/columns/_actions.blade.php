@php use App\Models\Tickets; @endphp
@php
    /**
     * @var Tickets $ticket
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
        <a href="{{ route('tickets.recurring.edit', ['ticket' => $ticket]) }}"
           class="menu-link px-3">
            {{ __('Edit') }}
        </a>

        <a href="{{ route('tickets.recurring.show', ['ticket' => $ticket]) }}"
           class="menu-link px-3">
            {{ __('View') }}
        </a>

        <a href="#"
           class="menu-link px-3"
           data-record-id="{{ $ticket->getId() }}"
           data-bs-toggle="modal"
           data-bs-target="#kt_modal_extend_due_date">
            {{__('Extend')}}
        </a>

        <a href="#" id="delete-ticket-{{ $ticket->getId() }}"
           data-record-id="{{ $ticket->getId() }}"
           data-record-instance="{{ getClassName(Tickets::class) }}"
           data-dt-instance="recurring-tickets-table"
           class="menu-link px-3 fs-.7 delete-record-btn">
            {{ __('Delete') }}
        </a>
    </div>
    <!--end::Menu item-->
</div>
<!--end::Menu-->