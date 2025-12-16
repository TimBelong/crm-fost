@php use App\Enums\VisitStatuses;use App\Livewire\Forms\VisitForm;use App\Models\Suppliers; use App\Enums\VisitTypes; @endphp
@php
    /**
     * @var Suppliers $supplier
     * @var VisitForm $form
     */
@endphp
<div class="modal fade" id="kt_modal_{{$action}}_visit" tabindex="-1" data-bs-keyboard="false" aria-hidden="true"
     wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}_visit_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Visit') }}
                </h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                    {!! getIcon('cross','fs-1') !!}
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body px-5 my-7">
                <!--begin::Form-->
                <form id="kt_modal_{{$action}}_visit_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.client_branch_id" name="client_branch_id"/>
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_{{$action}}_visit_scroll">
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="client_branch_select_{{$action}}"
                                   class="required fw-semibold fs-7 mb-2">
                                {{ __('Branch') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='client_branch_select_{{$action}}'
                                    class="form-select form-select-sm form-select-solid client_branch_select"
                                    data-control="select2"
                                    data-action="{{$action}}"
                                    data-route="{{ route('client.branches.list') }}"
                                    data-dropdown-parent="#kt_modal_{{$action}}_visit"
                                    data-event-name="visit.change.client_branch_id"
                                    data-event-name-unselect="visit.change.client_branch_id"
                                    data-placeholder="{{__('Select an branch')}}"
                                    wire:model="form.client_branch_id"
                                    name="form.client_branch_id"
                                    data-hide-search="true">
                                <option value="{{$form->getClientBranchId()}}" selected="selected">
                                    {{ $form->branch?->getLabel() ?? '' }}
                                </option>
                            </select>
                            <!--end::Input-->
                            @error('form.client_branch_id')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="car_select_{{$action}}" class="fw-semibold fs-7 mb-2">
                                {{__('Car')}}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='car_select_{{$action}}'
                                    class="form-select form-select-sm form-select-solid car_select"
                                    data-control="select2"
                                    data-placeholder="{{__('Select an option')}}"
                                    wire:model="form.car_id"
                                    name="form.car_id"
                                    data-action="{{$action}}"
                                    data-route="{{ route('cars.list') }}"
                                    data-dropdown-parent="#kt_modal_{{$action}}_visit"
                                    data-event-name="visit.change.car_id"
                                    data-hide-search="true">
                                <option value="{{$form->getCarId()}}" selected="selected">
                                    {{ $form->carLabel() }}
                                </option>
                            </select>
                            <!--end::Input-->
                            @error('form.car_id')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="type_select_{{$action}}" class="fw-semibold fs-7 mb-2">
                                {{__('Visit type')}}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='type_select_{{$action}}'
                                    class="form-select form-select-sm form-select-solid visit_type_select"
                                    data-control="select2"
                                    data-placeholder="{{ __('Select an option') }}"
                                    wire:model="form.type"
                                    data-action="{{$action}}"
                                    name="form.type"
                                    data-event-name="visit.change.visit_type"
                                    data-hide-search="true">
                                <option></option>
                                @foreach(VisitTypes::selectListData() as $type => $label)
                                    @if($form->getType() === $type)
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
                            <!--end::Input-->
                            @error('form.type')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="visit_orders_select_{{$action}}" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                {{__('Orders')}}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='visit_orders_select_{{$action}}'
                                    class="form-select form-select-sm form-select-sm form-select-solid"
                                    data-control="select2"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-route="{{ route('orders.list') }}"
                                    data-event-name="visit.change.orders"
                                    data-event-name-unselect="visit.unselect.orders"
                                    data-depends-on-select="#client_branch_select_{{$action}}, #type_select_{{$action}}"
                                    data-depends-on-param="branch_id, visit_type"
                                    name="form.orders_id"
                                    multiple="multiple"
                                    data-hide-search="true">
                                @foreach($form->getOrdersId() ?? [] as $order)
                                    <option value="{{ Arr::get($order, 'id') }}" selected>
                                        {{ Arr::get($order, 'text') }}
                                    </option>
                                @endforeach
                            </select>
                            <!--end::Input-->
                            @error('form.visits_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <!--begin::Input group-->
                        <div class="fv-row mb-3">
                            <!--begin::Label-->
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                {{__('Materials') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select class="form-select form-select-sm form-select-solid"
                                    data-control="select2"
                                    data-route="{{ route('materials.list') }}"
                                    data-event-name="visit.select.materials"
                                    data-event-name-unselect="visit.unselect.materials"
                                    data-placeholder="{{__('Select an option')}}"
                                    name="form.materials_id"
                                    multiple="multiple"
                                    data-hide-search="true">
                                @foreach($form->getMaterialsId() ?? [] as $material)
                                    <option value="{{ Arr::get($material, 'id') }}" selected>
                                        {{ Arr::get($material, 'text') }}
                                    </option>
                                @endforeach
                            </select>
                            <!--end::Input-->
                            @error('form.materials_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="employee_select_{{$action}}" class="fw-semibold fs-7 mb-2">
                                {{__('Employee')}}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='employee_select_{{$action}}'
                                    class="form-select form-select-sm form-select-solid employee_select"
                                    data-control="select2"
                                    data-placeholder="{{__('Select an option')}}"
                                    wire:model="form.employee_id"
                                    name="form.employee_id"
                                    data-action="{{$action}}"
                                    data-route="{{ route('employees.list') }}"
                                    data-dropdown-parent="#kt_modal_{{$action}}_visit"
                                    data-event-name="visit.change.employee_id"
                                    data-hide-search="true">
                                <option value="{{$form->getEmployeeId()}}" selected="selected">
                                    {{ $form->employeeLabel() }}
                                </option>
                            </select>
                            <!--end::Input-->
                            @error('form.employee_id')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="status_select" class="required fw-semibold fs-7 mb-2">
                                {{__('Status')}}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='status_select_{{$action}}'
                                    class="form-select form-select-sm form-select-solid"
                                    data-control="select2"
                                    data-placeholder="{{__('Select a status')}}"
                                    data-action="{{$action}}"
                                    data-event-name="visit.change.status"
                                    wire:model="form.status"
                                    name="form.status"
                                    data-hide-search="true">
                                @foreach(VisitStatuses::listData() as $status => $label)
                                    @if($form->getStatus()===$status)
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
                            @error('form.status')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-7 mb-2">
                                {{ __('Visit date') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid visit_date_datepicker"
                                   data-plugin="flatpickr"
                                   data-control="datepicker"
                                   placeholder="{{ __('Pick a date') }}"
                                   data-saved-date="{{ $form->getDate() }}"
                                   data-action="{{$action}}"
                                   data-event-name="visit.change.visit_date"
                                   wire:model="form.date"
                                   name="date"
                                   value="{{ $form->getDate() }}"/>
                            <!--end::Input-->
                            @error('form.visit_date')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="visit_work_start_datepicker_{{$action}}" class="fw-semibold fs-7 mb-2">
                                {{ __('Start of work') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid visit_datetime_datepicker"
                                   placeholder="{{ __('Pick a date') }}"
                                   id="visit_work_start_datepicker_{{$action}}"
                                   data-saved-date="{{ $form->getWorkStartDatetime() ? Carbon\Carbon::parse($form->getWorkStartDatetime())->tz(config('app.timezone_display'))->format('Y-m-d H:i') : 'null'}}"
                                   data-action="{{$action}}"
                                   data-plugin="flatpickr"
                                   data-control="datetime-picker"
                                   data-event-name="visit.change.work_start_datetime"
                                   wire:model="form.work_start_datetime"
                                   name="work_start_datetime"
                                   value="{{ $form->getWorkStartDatetime() }}"/>
                            <!--end::Input-->
                            @error('form.work_start_datetime')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="visit_work_end_datepicker_{{$action}}" class="fw-semibold fs-7 mb-2">
                                {{ __('End of work') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid visit_datetime_datepicker mb-5"
                                   placeholder="{{ __('Pick a date') }}"
                                   id="visit_work_end_datepicker_{{$action}}"
                                   data-plugin="flatpickr"
                                   data-control="datetime-picker"
                                   data-saved-date="{{ $form->getWorkEndDatetime() ? Carbon\Carbon::parse($form->getWorkEndDatetime())->tz(config('app.timezone_display'))->format('Y-m-d H:i') : 'null' }}"
                                   data-action="{{$action}}"
                                   data-event-name="visit.change.work_end_datetime"
                                   wire:model="form.work_end_datetime"
                                   name="work_end_datetime"
                                   value="{{ $form->getWorkEndDatetime() }}"/>
                            <!--end::Input-->
                            @error('form.work_end_datetime')
                                <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Scroll-->
                    <!--begin::Actions-->
                    <div class="text-center pt-15">
                        <button type="reset"
                                class="btn btn-sm btn-light me-3"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                                wire:loading.attr="disabled">
                            {{__('Discard')}}
                        </button>
                        <button type="submit" id="submit-calendar-event" class="btn btn-sm btn-primary">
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
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>