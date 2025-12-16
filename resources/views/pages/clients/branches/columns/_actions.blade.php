@php use App\Models\ClientBranches; @endphp
@php
    /**
     * @var ClientBranches $branch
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
        <a href="{{ route('client.branches.update', compact('branch')) }}"
           class="menu-link px-3"
           data-branch-id="{{ $branch->getId() }}"
           data-kt-action="update_row">
            {{ __('Edit') }}
        </a>
    </div>
    <!--end::Menu item-->
    <!--begin::Menu item-->
    <div class="menu-item px-3">
        <a href="#"
           class="menu-link px-3"
           data-branch-id="{{ $branch->getId() }}"
           data-confirm-text="{{ __('Are you sure?') }}"
           data-confirm-yes="{{ __('Yes') }}"
           data-confirm-no="{{ __('No') }}"
           data-kt-action="delete_row">
            {{ __('Remove') }}
        </a>
    </div>
    <!--end::Menu item-->
</div>
<!--end::Menu-->