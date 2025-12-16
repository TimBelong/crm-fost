@php use App\Enums\EmployeeRoles; @endphp

<div class="col mb-5">
    <div class="row gy-5 gx-xl-10">
        <!--begin::Col-->
        <div class="col-sm-6 col-xl-2 mb-xl-5">
            <a href="{{ route('employees.without-residence-permit', ['type' => $employeeType ?? 'company']) }}" class="text-decoration-none">
                <div class="card h-lg-100 cursor-pointer shadow-sm hover-elevate-up overflow-hidden position-relative">
                    <span class="position-absolute top-0 start-0 w-3px h-100 bg-danger rounded-start"></span>
                    <div class="card-body p-4">
                        <!--begin::Icon-->
                        <div class="mb-3">
                            <span class="svg-icon svg-icon-primary svg-icon-2x">
                                <i class="bi bi-file-earmark-person text-danger opacity-75 fs-2"></i>
                            </span>
                        </div>
                        <!--end::Icon-->
                        <!--begin::Number-->
                        <div class="d-flex align-items-center mb-1">
                            <div class="fs-2 fw-bolder counted" data-kt-countup="true" data-kt-countup-value="4500"
                                 data-kt-countup-prefix="$" data-kt-initialized="1">
                                {{ $employeesWithoutResidencePermit }}
                            </div>
                        </div>
                        <!--end::Number-->
                        <!--begin::Label-->
                        <div class="fw-semibold fs-6 text-gray-600">
                            @if(isset($employeeType) && $employeeType === EmployeeRoles::SUBSUPPLIER)
                                {{ __('Subsuppliers Without Residence Permit') }}
                            @else
                                {{ __('Employees Without Residence Permit') }}
                            @endif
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