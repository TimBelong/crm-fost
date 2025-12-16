@php use App\Models\Suppliers; @endphp
@php
    /**
     * @var Suppliers $supplier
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
{{--    <div class="menu-item px-3">--}}
{{--        <a href="{{ route('supplier.services.index', compact('supplier')) }}"--}}
{{--           class="menu-link px-3"--}}
{{--           data-kt-action="update_row">--}}
{{--            {{ __('Services') }}--}}
{{--        </a>--}}
{{--    </div>--}}
    <!--end::Menu item-->
    <!--begin::Menu item-->
    <div class="menu-item px-3">
        <a href="{{ route('suppliers.update', compact('supplier')) }}"
           class="menu-link px-3 fs-.7"
           data-client-id="{{ $supplier->getId() }}">
            {{ __('Edit') }}
        </a>
    </div>
    <!--end::Menu item-->
    <!--begin::Menu item-->
   <div class="menu-item px-3">
       <a href="#" id="delete-employee-{{ $supplier->getId() }}"
          data-record-id="{{ $supplier->getId() }}"
          data-record-instance="{{ getClassName($supplier::class) }}"
          data-dt-instance="suppliers-table"
          class="menu-link px-3 fs-.7 delete-record-btn">
           {{ __('Delete') }}
       </a>
   </div>
    <!--end::Menu item-->
</div>
<!--end::Menu-->