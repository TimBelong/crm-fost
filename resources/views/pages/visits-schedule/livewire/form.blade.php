@php use App\Enums\VisitTypes;use App\Livewire\Forms\VisitForm; @endphp
@php
    /**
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

            @if($action === 'add')
                <ul class="nav nav-pills nav-group nav-group-outline mx-auto d-flex justify-content-center mt-5"
                    id="formTabs" role="tablist">
                    <li class="nav-item">
                        <a class="btn btn-color-gray-500 btn-active btn-active-secondary px-6 py-3 me-2 text-center {{ $activeTab === 'form1' ? 'active' : '' }}"
                           id="form1-tab" data-bs-toggle="tab" href="#form1" role="tab" aria-controls="form1"
                           aria-selected="false"
                           wire:click.prevent="setActiveTab('form1')">
                            {{ __('Assign Employee') }}
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-color-gray-500 btn-active btn-active-secondary px-6 py-3 me-2 text-center {{ $activeTab === 'form2' ? 'active' : '' }}"
                           id="form2-tab" data-bs-toggle="tab" href="#form2" role="tab" aria-controls="form2"
                           aria-selected="true"
                           wire:click.prevent="setActiveTab('form2')">
                            {{ __('Add Visit') }}
                        </a>
                    </li>
                </ul>
            @endif

            <!--begin::Modal body-->
            <div class="modal-body px-5 my-7">
                <!--begin::Form-->
                <div class="tab-content" id="formTabsContent">
                    <!--begin::Form-->
                    <div class="tab-pane fade {{ $activeTab === 'form1' ? 'show active' : '' }}" id="form1"
                         role="tabpanel" aria-labelledby="form1-tab">
                        <form id="kt_modal_{{$action}}_assign_form" class="form" action="#" wire:submit="assignEmployee"
                              wire:ignore.self>
                            <div class="d-flex flex-column scroll-y px-5 px-lg-10"
                                 id="kt_modal_{{$action}}_visit_scroll">
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label class="fw-semibold fs-6 mb-2">
                                        {{__('Employee')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <select class="form-select form-select-sm form-select-solid assign_select"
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
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label for="visit_date_datepicker_{{$action}}"
                                           class="required fw-semibold fs-6 mb-2">
                                        {{ __('Visit date') }}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input class="form-control form-select-sm form-control-solid visit_date_datepicker"
                                           placeholder="{{ __('Pick a date') }}"
                                           data-plugin="flatpickr"
                                           data-control="datepicker"
                                           data-saved-date="{{ $form->getDate() }}"
                                           data-event-name="visit.change.visit_date"
                                           data-action="{{$action}}"
                                           wire:model="form.date"
                                           name="date"
                                           value="{{ $form->getDate() }}"/>
                                    <!--end::Input-->
                                    @error('form.date')
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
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
                    </div>
                    <!--end::Form-->
                    <!--begin::Form-->
                    <div class="tab-pane fade {{ $activeTab === 'form2' ? 'show active' : '' }}" id="form2"
                         role="tabpanel" aria-labelledby="form2-tab">
                        <form id="kt_modal_{{$action}}_visit_form" class="form" action="#" wire:submit="save"
                              wire:ignore.self>
                            <input type="hidden" wire:model="form.client_branch_id" name="client_branch_id"/>
                            <!--begin::Scroll-->
                            <div class="d-flex flex-column scroll-y px-5 px-lg-10"
                                 id="kt_modal_{{$action}}_visit_scroll">
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label class="fw-semibold fs-6 mb-2">
                                        {{ __('Branch') }}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <select class="form-select form-select-sm form-select-solid client_branch_select"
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
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label class="fw-semibold fs-6 mb-2">
                                        {{__('Visit type')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <select class="form-select form-select-sm form-select-solid visit_type_select"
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
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label class="fw-semibold fs-6 mb-2">
                                        {{__('Car')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <select class="form-select form-select-sm form-select-solid car_select"
                                            data-control="select2"
                                            data-placeholder="{{__('Select an option')}}"
                                            wire:model="form.car_id"
                                            name="form.car_id"
                                            data-action="{{$action}}"
                                            data-route="{{ route('cars.list') }}"
                                            data-dropdown-parent="#kt_modal_{{$action}}_visit"
                                            data-event-name="visit.change.car_id"
                                            data-event-name-unselect="visit.change.car_id"
                                            data-hide-search="true">
                                        <option value="{{$form->getCarId()}}" selected="selected">
                                            {{ $form->carLabel() }}
                                        </option>
                                    </select>
                                    <!--end::Input-->
                                    @error('form.car_id')
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label class="fw-semibold fs-6 mb-2">
                                        {{__('Employee')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <select class="form-select form-select-sm form-select-solid employee_select"
                                            data-control="select2"
                                            data-placeholder="{{__('Select an option')}}"
                                            wire:model="form.employee_id"
                                            name="form.employee_id"
                                            data-action="{{$action}}"
                                            data-route="{{ route('employees.list') }}"
                                            data-dropdown-parent="#kt_modal_{{$action}}_visit"
                                            data-event-name="visit.change.employee_id"
                                            data-event-name-unselect="visit.change.employee_id"
                                            data-hide-search="true">
                                        <option value="{{$form->getEmployeeId()}}" selected="selected">
                                            {{ $form->employeeLabel() }}
                                        </option>
                                    </select>
                                    <!--end::Input-->
                                    @error('form.employee_id')
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label class="required fw-semibold fs-6 mb-2">
                                        {{ __('Visit date') }}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input class="form-control form-control-sm from-control-sm form-control-solid visit_date_datepicker"
                                           placeholder="{{ __('Pick a date') }}"
                                           data-plugin="flatpickr"
                                           data-control="datepicker"
                                           data-saved-date="{{ $form->getDate() }}"
                                           data-event-name="visit.change.visit_date"
                                           data-action="{{$action}}"
                                           wire:model="form.date"
                                           name="date"
                                           value="{{ $form->getDate() }}"/>
                                    <!--end::Input-->
                                    @error('form.date')
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row mb-3">
                                    <!--begin::Label-->
                                    <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                        {{__('Orders')}}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <select class="form-select form-select-sm form-select-solid"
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
                                    @error('form.orders_id')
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

                    </div>
                    <!--end::Form-->
                </div>

            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>