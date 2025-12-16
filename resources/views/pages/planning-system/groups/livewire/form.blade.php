@php use App\Models\VisitGroups; use App\Livewire\Forms\VisitGroupsForm; use App\Enums\OrderTypes; @endphp
@php
    /**
     * @var VisitGroups $visitGroup
     * @var VisitGroupsForm $form
     */
@endphp
<div class="modal fade" id="kt_modal_{{$action}}_visit_group" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <div class="card">
                <div class="modal-header" id="kt_modal_{{$action}}_employee_header">
                    <!--begin::Modal title-->
                    <h2 class="fw-bold">
                        {{ __(ucwords($action) . ' visit group') }}
                        @if(Auth::user()->hasRole('administrator') || $form->visit?->getManagerApproved())
                            @if($form->visit?->hasShift())
                                <a href="{{ route('attendance.manage', ['shiftId' => $form->visit?->firstShift()->getId()]) }}"
                                   class="btn btn-sm btn-light-primary px-2 py-1">
                                    {{ __('Attendance') }}
                                </a>
                            @endif
                        @endif
                    </h2>
                    <!--end::Modal title-->


                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                        {!! getIcon('cross','fs-1') !!}
                    </div>
                    <!--end::Close-->
                </div>
                <div class="card-body">
                    <div class="modal-body px-0 pt-0 pb-0">
                        <!--begin::Form-->
                        <form id="kt_modal_{{$action}}_visit_group" class="form" action="#" wire:submit="save">
                            <input type="hidden" wire:model="form.company_id" name="company_id"/>

                            <table class="table gy-1 gs-2">
                                <tr>
                                    <th class="align-middle">
                                        <div class="fw-semibold text-gray-500">
                                            {{ __('Branch') }}:&nbsp;
                                        </div>
                                    </th>
                                    <td class="align-middle">
                                        <div class="symbol-group symbol-hover ms-0 me-2">
                                        <span class="me-2">
                                            {{ $form->visit?->clientBranch->getNumber() . ' | ' . $form->visit?->clientBranch?->client?->getName() }}
                                        </span>
                                            @if (Auth::user()->hasRole('administrator') && $form->visit !== null)
                                                <a class="btn btn-sm btn-light-primary px-2 py-1 text-center"
                                                   target="_blank"
                                                   href="{{ route('client.branches.update', $form->visit?->clientBranch) }}">
                                                    <span class="bi bi-pencil-fill fs-8"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    @if($form->visit?->hasGroup())
                                        <th class="align-middle">
                                            <div class="fw-semibold text-gray-500">
                                                <button
                                                        class="btn btn-sm btn-light-danger"
                                                        wire:click="deleteVisitGroup({{ $form->visit?->getId() }})">
                                                    <span class="bi bi-trash-fill fs-8"></span>
                                                </button>
                                            </div>
                                        </th>
                                    @endif
                                </tr>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-gray-500">
                                            {{ __('Address') }}:&nbsp;
                                        </div>
                                    </td>
                                    <td>
                                        <div class="symbol-group symbol-hover ms-0 me-2 mb-2">
                                            {{ $form->visit?->clientBranch?->getCity() . ' | ' .$form->visit?->clientBranch?->getAddress() }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-gray-500">
                                            {{ __('Visit date') }}:&nbsp;
                                        </div>
                                    </td>
                                    <td>
                                        <div class="symbol-group symbol-hover ms-0 me-2 mb-2">
                                            {{ $form->visit?->getDate() ? Carbon\Carbon::parse($form->visit?->getDate())->tz(config('app.timezone_display'))->format('d.m.Y'): '-' }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-gray-500 required">
                                            {{ __('Supervisor') }}:&nbsp;
                                        </div>
                                    </td>
                                    <td>
                                        <div class="symbol-group symbol-hover ms-0 me-2 mb-2">
                                            <select class="form-select form-select-sm form-select-solid visit_group_supervisor_select"
                                                    data-control="select2"
                                                    data-route="{{ route('employees.list') }}"
                                                    data-event-name="visit-group.change.supervisor"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    data-dropdown-parent="#kt_modal_{{$action}}_visit_group"
                                                    wire:model="form.supervisor_id"
                                                    name="form.supervisor_id"
                                                    data-hide-search="true">
                                                <option value="{{$form->getSupervisorId()}}" selected="selected">
                                                    {{ $form->supervisorLabel() }}
                                                </option>
                                            </select>
                                            <!--end::Input-->
                                            @error('form.supervisor_id')
                                            <span class="text-danger">{{ $message }}</span> @enderror
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <h4 class="my-5 text-gray-500">{{__('Employees')}}</h4>

                            <div class="d-flex align-items-center justify-content-between mb-10">
                                <div class="col-8">
                                    <select class="form-select form-select-sm form-select-solid attendance_employee_select"
                                            data-control="select2"
                                            data-route="{{ route('employees.list') }}"
                                            data-event-name="visit-group.change.employee"
                                            data-placeholder="{{__('Add Employee')}}"
                                            data-dropdown-parent="#kt_modal_{{$action}}_visit_group"
                                            wire:model="employee_id"
                                            name="employee_id"
                                            data-hide-search="true">
                                        <option value="" selected="selected">

                                        </option>
                                    </select>
                                </div>

                                <div class="col-4 d-flex justify-content-end ps-5">
                                    <a class="btn btn-sm btn-light-primary"
                                       style="width: 100%"
                                       wire:click="showEmployeeArea()">
                                        {!! getIcon('plus', 'fs-4', '', 'i') !!}
                                        {{ __('New Employee') }}
                                    </a>
                                </div>
                            </div>

                            @if($newEmployeeArea === true)
                                <div class="d-flex align-items-center justify-content-between mt-5" style="gap: 5px;">
                                    <input type="text"
                                           name="employee_first_name"
                                           wire:model="employee_first_name"
                                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                           placeholder="{{ __('First Name') }}"/>

                                    <input type="text"
                                           name="employee_last_name"
                                           wire:model="employee_last_name"
                                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                           placeholder="{{ __('Last Name') }}"/>

                                    <input type="text"
                                           name="employee_document_id"
                                           wire:model="employee_document_id"
                                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                           placeholder="{{ __('Document ID') }}"/>

                                    <a class="btn btn-sm btn-primary w-300px"
                                       wire:click="addNewEmployee()">
                                        {{ __('Add') }}
                                    </a>
                                </div>
                            @endif

                            <table class="table align-middle table-row-bordered table-row-solid mt-10">
                                <!--begin::Thead-->
                                <thead class="border-gray-200 fs-5 fw-semibold bg-lighten">
                                <tr>
                                    <th class="min-w-100px text-start px-0">{{ __('First Name') }}</th>
                                    <th class="min-w-100px">{{ __('Last Name') }}</th>
                                    <th class="min-w-100px">{{ __('Document ID') }}</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <!--end::Thead-->

                                <tbody class="fw-6 fw-semibold text-gray-600">
                                @foreach ($form->getVisitAttendance() ?? [] as $index => $item)
                                    <tr>
                                        <td>
                                            <div>
                                                {{$item->employee->getFirstName() }}
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                {{ $item->employee->getLastName() }}
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                {{$item->employee->getIdDocument() }}
                                            </div>
                                        </td>
                                        <td>
                                            <a class="btn btn-sm btn-light-danger"
                                               wire:click="deleteEmployee({{ $index }})">
                                                <span class="bi bi-trash-fill fs-8"></span>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>

                            <div class="text-end pt-15">
                                <button type="reset"
                                        class="btn btn-sm btn-light me-3"
                                        data-bs-dismiss="modal"
                                        aria-label="Close"
                                        wire:loading.attr="disabled">
                                    {{__('Discard')}}
                                </button>
                                <button type="submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label" wire:loading.remove>
                                {{__('Submit')}}
                            </span>
                                    <span class="indicator-progress" wire:loading>
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>
                        <!--end::Form-->
                    </div>
                </div>
            </div>

            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
