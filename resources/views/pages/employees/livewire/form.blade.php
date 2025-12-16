@php use App\Models\Employees; use App\Livewire\Forms\EmployeeForm; use App\Enums\EmployeeRoles; @endphp
@php
    /**
     * @var Employees $employee
     * @var EmployeeForm $form
     */
@endphp

<div wire:ignore.self>
    <div class="row mb-10">
        <div class="col-lg-12">
            <div class="files-form-wrapper pb-3">
                <div class="tabs">
                    <ul id="orderTabsNav" class="nav nav-tabs tabs-custom tabs-effect-scale tabs-theme-1">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_main_1">
                                <i class="icon-book"></i>{{ __('Form') }}
                            </button>
                        </li>
                        @if($action === 'update')
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_main_2">
                                    <i class="icon-list-alt"></i>{{ __('Vocations') }}
                                </button>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="tab-content" id="mainTabContent">
                <div class="tab-pane fade show active" id="kt_tab_pane_main_1" role="tabpanel">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card">
                                <!--begin::Form-->
                                <form id="{{$action}}_employee_form" class="card-body px-2" action="#"
                                      wire:submit="save">
                                    <input type="hidden" wire:model="form.company_id" name="company_id"/>

                                    <div class="row">
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('First Name') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" wire:model="form.first_name" name="first_name"
                                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                   placeholder="{{ __('First Name') }}"/>
                                            <!--end::Input-->
                                            @error('form.first_name')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Last Name') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" wire:model="form.last_name" name="last_name"
                                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                   placeholder="{{ __('Last Name') }}"/>
                                            <!--end::Input-->
                                            @error('form.last_name')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label for="employees_companies_select"
                                                   class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{__('Companies')}}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select id='employees_companies_select'
                                                    class="form-select form-select-sm form-select-solid employees_companies_select"
                                                    data-control="select2"
                                                    data-route="{{ route('companies.list', ['exclude_all' => true]) }}"
                                                    data-event-name="employees.change.companies"
                                                    data-event-name-unselect="employees.unselect.companies"
                                                    multiple="multiple"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    name="form.companies_id"
                                                    data-hide-search="true">
                                                @foreach($form->getCompaniesId() ?? [] as $company)
                                                    <option value="{{ Arr::get($company, 'id') }}" selected>
                                                        {{ Arr::get($company, 'text') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <!--end::Input-->
                                            @error('form.companies_id')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label for="employees_suppliers_select"
                                                   class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{__('Suppliers')}}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select id='employees_suppliers_select'
                                                    class="form-select form-select-sm form-select-solid employees_supliers_select"
                                                    data-control="select2"
                                                    data-route="{{ route('suppliers.list')}}"
                                                    data-event-name="employees.change.suppliers"
                                                    data-event-name-unselect="employees.unselect.suppliers"
                                                    multiple="multiple"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    name="form.suppliers_id"
                                                    data-hide-search="true">
                                                @foreach($form->getSuppliersId() ?? [] as $company)
                                                    <option value="{{ Arr::get($company, 'id') }}" selected>
                                                        {{ Arr::get($company, 'text') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <!--end::Input-->
                                            @error('form.suppliers_id')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->
                                        @error('companies_suppliers')
                                        <div class="col-12">
                                            <span class="text-danger">{{ __($message) }}</span>
                                        </div>
                                        @enderror
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Departments') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Select-->
                                            <select class="form-select form-select-sm form-select-solid employees_departments_select"
                                                    data-control="select2"
                                                    data-route="{{ route('departments.list') }}"
                                                    data-event-name="employees.change.departments"
                                                    data-event-name-unselect="employees.unselect.departments"
                                                    multiple="multiple"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    name="form.departments_id"
                                                    data-hide-search="true">
                                                @foreach($form->getDepartmentsId() ?? [] as $department)
                                                    <option value="{{ Arr::get($department, 'id') }}" selected>
                                                        {{ Arr::get($department, 'text') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <!--end::Select-->
                                            @error('form.departments_id')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Role') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Select-->
                                            <select class="form-select form-select-sm form-select-solid employee_role_select"
                                                    data-control="select2"
                                                    data-event-name="employees.change.role"
                                                    data-event-name-unselect="employees.unselect.role"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    data-allow-clear="false"
                                                    name="form.roles"
                                                    wire:model="form.roles"
                                                    multiple="multiple"
                                                    data-hide-search="true">
                                                @foreach(EmployeeRoles::listData() as $status => $label)
                                                    <option value="{{ $status }}">
                                                        {{ __($label)  }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <!--end::Select-->
                                            @error('form.roles')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Phone') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" wire:model="form.phone" name="phone"
                                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                   placeholder="{{ __('Phone') }}"/>
                                            <!--end::Input-->
                                            @error('form.phone')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Email') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" wire:model="form.email" name="email"
                                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                   placeholder="{{ __('Email') }}"/>
                                            <!--end::Input-->
                                            @error('form.email')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Document Id') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" wire:model="form.id_document" name="id_document"
                                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                   placeholder="{{ __('Document Id') }}"/>
                                            <!--end::Input-->
                                            @error('form.id_document')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Document valid date') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-sm form-control-solid"
                                                   placeholder="{{ __('Pick a date') }}"
                                                   data-plugin="flatpickr"
                                                   data-control="datepicker"
                                                   id="employee_doc_valid_date"
                                                   data-saved-date="{{ $form->getDocValidDate() }}"
                                                   data-event-name="employee.change.doc_valid_date"
                                                   wire:model="form.id_doc_valid_date"
                                                   name="id_doc_valid_date"
                                                   value="{{ $form->getDocValidDate() }}"/>
                                            <!--end::Input-->
                                            @error('form.id_doc_valid_date')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Residence permit') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Select-->
                                            <select class="form-select form-select-sm form-select-solid"
                                                    data-control="select2"
                                                    data-event-name="employee.change.residence_permit"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    data-hide-search="true"
                                                    wire:model="form.residence_permit"
                                                    name="residence_permit">
                                                <option value="">{{ __('Select an option') }}</option>
                                                <option value="1">{{ __('Yes') }}</option>
                                                <option value="0">{{ __('No') }}</option>
                                            </select>
                                            <!--end::Select-->
                                            @error('form.residence_permit')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Residence Permit Valid Until') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-sm form-control-solid"
                                                   placeholder="{{ __('Pick a date') }}"
                                                   data-plugin="flatpickr"
                                                   data-control="datepicker"
                                                   id="employee_res_valid_date"
                                                   data-saved-date="{{ $form->getResValidDate() }}"
                                                   data-event-name="employee.change.res_valid_date"
                                                   wire:model="form.rest_permit_valid_date"
                                                   name="rest_permit_valid_date"
                                                   value="{{ $form->getResValidDate() }}"/>
                                            <!--end::Input-->
                                            @error('form.rest_permit_valid_date')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Position') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" wire:model="form.position" name="position"
                                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                   placeholder="{{ __('Position') }}"/>
                                            <!--end::Input-->
                                            @error('form.position')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Day shift rate') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Select-->
                                            <select class="form-select form-select-sm form-select-solid employees_day_shift_rate_select"
                                                    data-control="select2"
                                                    data-route="{{ route('wage-rates.list') }}"
                                                    data-event-name="employees.change.day_shift_rate"
                                                    data-event-name-unselect="employees.unselect.day_shift_rate"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    name="form.day_shift_rate"
                                                    data-hide-search="true">
                                                <option value="{{$form->getDayShiftRate()}}" selected="selected">
                                                    {{ $form->getDayShiftRateLabel() }}
                                                </option>
                                            </select>
                                            <!--end::Select-->
                                            @error('form.departments_id')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Night shift rate') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Select-->
                                            <select class="form-select form-select-sm form-select-solid employees_night_shift_rate_select"
                                                    data-control="select2"
                                                    data-route="{{ route('wage-rates.list') }}"
                                                    data-event-name="employees.change.night_shift_rate"
                                                    data-event-name-unselect="employees.unselect.night_shift_rate"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    name="form.night_shift_rate"
                                                    data-hide-search="true">
                                                <option value="{{$form->getNightShiftRate()}}" selected="selected">
                                                    {{ $form->getNightShiftRateLabel() }}
                                                </option>
                                            </select>
                                            <!--end::Select-->
                                            @error('form.night_shift_rate')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Overtime rate') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Select-->
                                            <select class="form-select form-select-sm form-select-solid employees_overtime_rate_select"
                                                    data-control="select2"
                                                    data-route="{{ route('wage-rates.list') }}"
                                                    data-event-name="employees.change.overtime_rate"
                                                    data-event-name-unselect="employees.unselect.overtime_rate"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    name="form.overtime_rate"
                                                    data-hide-search="true">
                                                <option value="{{$form->getOvertimeRate()}}" selected="selected">
                                                    {{ $form->getOvertimeRateLabel() }}
                                                </option>
                                            </select>
                                            <!--end::Select-->
                                            @error('form.overtime_rate')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-6">
                                            <label class="fw-semibold fs-7 mb-1">
                                                {{ __('Fixed-term contract') }}
                                            </label>
                                            <div class="form-check form-switch">
                                                <input type="checkbox"
                                                       wire:model.live="is_fixed_term_contract"
                                                       wire:change="toggleFixedTermContract($event.target.checked)"
                                                       class="form-check-input"
                                                       value="1"/>
                                            </div>
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-12">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap @if($is_fixed_term_contract) required @endif">
                                                {{ __('Contract validity') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input group-->
                                            <div class="input-group mb-2">
                                                <div class="d-flex w-50">
                                                    <input class="form-control form-control-sm form-control-solid rounded-end-0"
                                                           placeholder="{{ __('From') }}"
                                                           data-plugin="flatpickr"
                                                           data-control="datepicker"
                                                           id="employee_contract_valid_from"
                                                           data-saved-date="{{ $form->getContractValidFrom() ?? '' }}"
                                                           data-event-name="employee.change.contract_valid_from"
                                                           wire:model="form.contract_valid_from"
                                                           name="contract_valid_from"/>
                                                    <span class="input-group-text border-0 bg-light-primary rounded-0">
                                            <i class="ki-duotone ki-calendar-tick fs-2">
                                                <span class="path1"></span>
                                                <span class="path2"></span>
                                            </i>
                                        </span>
                                                </div>
                                                @if($is_fixed_term_contract)
                                                    <div class="d-flex w-50">
                                                        <input class="form-control form-control-sm form-control-solid rounded-start-0"
                                                               placeholder="{{ __('To') }}"
                                                               data-plugin="flatpickr"
                                                               data-control="datepicker"
                                                               id="employee_contract_valid_until"
                                                               data-saved-date="{{ $form->getContractValidUntil() ?? '' }}"
                                                               data-event-name="employee.change.contract_valid_until"
                                                               wire:model="form.contract_valid_until"
                                                               name="contract_valid_until"/>
                                                    </div>
                                                @else
                                                    <input type="hidden" wire:model="form.contract_valid_until"
                                                           value="{{ now()->addYears(100)->format('Y-m-d') }}">
                                                @endif
                                            </div>
                                            <!--end::Input group-->
                                            @error('form.contract_valid_from')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                            @error('form.contract_valid_until')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->

                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 col-lg-12">
                                            <label class="fw-semibold fs-7 mb-1">
                                                {{ __('Is Driver') }}
                                            </label>
                                            <div class="form-check form-switch">
                                                <input type="checkbox"
                                                       wire:model.live="form.is_driver"
                                                       wire:change="toggleIsDriver($event.target.checked)"
                                                       class="form-check-input"
                                                       value="1"
                                                       {{ $form->getIsDriver() ? 'checked' : '' }}/>
                                            </div>
                                        </div>
                                        <!--end::Input group-->

                                        @if($form->getIsDriver())
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3 col-lg-6">
                                                <!--begin::Label-->
                                                <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Driver License Number') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.license_driver_number" name="license_driver_number"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Driver License Number') }}"/>
                                                <!--end::Input-->
                                                @error('form.license_driver_number')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->

                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3 col-lg-6">
                                                <!--begin::Label-->
                                                <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Driver License Expiry Date') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input class="form-control form-control-sm form-control-solid"
                                                       placeholder="{{ __('Pick a date') }}"
                                                       data-plugin="flatpickr"
                                                       data-control="datepicker"
                                                       id="employee_driver_license_expiry_date"
                                                       data-saved-date="{{ $form->getDriverLicenseExpiryDate() }}"
                                                       data-event-name="employee.change.driver_license_expiry_date"
                                                       wire:model="form.driver_license_expiry_date"
                                                       name="driver_license_expiry_date"
                                                       value="{{ $form->getDriverLicenseExpiryDate() }}"/>
                                                <!--end::Input-->
                                                @error('form.driver_license_expiry_date')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                        @endif

                                        @if($action === 'add')
                                            <div class="fv-row mb-3 col-lg-6">
                                                <label class="fw-semibold fs-7 mb-1">
                                                    {{ __('Send Welcome Email') }}
                                                </label>
                                                <div class="form-check form-switch">
                                                    <input type="checkbox"
                                                           wire:model="form.send_welcome_mail"
                                                           name="send_welcome_mail"
                                                           class="form-check-input"
                                                           value="1"
                                                            {{ $form->send_welcome_mail ? 'checked' : '' }}/>
                                                </div>
                                                @error('form.send_welcome_mail')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                        @endif
                                    </div>

                                    <!--begin::Actions-->
                                    <div class="text-end pt-5">
                                        <a href="{{ route('employees.index') }}"
                                           class="btn btn-sm btn-light me-3"
                                           wire:loading.attr="disabled">
                                            {{__('Back')}}
                                        </a>
                                        <button type="submit" class="btn btn-sm btn-primary"
                                                wire:loading.attr="disabled">
                            <span class="indicator-label" wire:loading.remove wire:target="save">
                                {{__('Submit')}}
                            </span>
                                            <span class="indicator-progress" wire:loading wire:target="save">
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
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-body" id="employee-file-block-ui-target">
                                    <div class="files-form-wrapper pb-3">
                                        <ul id="filesTabsNav" class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                                            <li class="nav-item">
                                                <button class="nav-link active" data-bs-toggle="tab"
                                                        data-bs-target="#kt_tab_pane_1">
                                                    {{ __('Residence permit') }}
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab"
                                                        data-bs-target="#kt_tab_pane_3">
                                                    {{ __('ID Document') }}
                                                </button>
                                            </li>
                                            <li class="nav-item">
                                                <button class="nav-link" data-bs-toggle="tab"
                                                        data-bs-target="#kt_tab_pane_2">
                                                    {{ __('Attachments') }}
                                                </button>
                                            </li>
                                        </ul>

                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                                                @include('pages.employees.livewire._partials.residence-permit-file-dz-area')
                                            </div>
                                            <div class="tab-pane fade show" id="kt_tab_pane_3" role="tabpanel">
                                                @include('pages.employees.livewire._partials.id-doc-file-dz-area')
                                            </div>
                                            <div class="tab-pane fade show" id="kt_tab_pane_2" role="tabpanel">
                                                @include('pages.employees.livewire._partials.attachments-dz-area')
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($action === 'update')
                    <div class="tab-pane fade" id="kt_tab_pane_main_2" role="tabpanel">
                        <livewire:employee-vacations.control-vacations :employee="$employee"/>
                    </div>
                @endif
            </div>
        </div>
        <livewire:employee-vacations.update-vacation></livewire:employee-vacations.update-vacation>
    </div>

    @push('scripts')
        <script>
            function initActiveTab() {
                var tabIdFromUrl = window.location.hash;
                if (tabIdFromUrl) {
                    var activeTabBtn = $('[data-bs-target="' + tabIdFromUrl + '"]');
                    if (activeTabBtn) {
                        var tab = new bootstrap.Tab(activeTabBtn);
                        tab.show();
                    }
                }
            }

            $(document).ready(function ($) {
                $(document).on('click', '[data-bs-toggle="tab"]', function (event) {
                    var activeTabId = $(this).attr('data-bs-target');
                    history.pushState(null, null, activeTabId);
                });

                const modal = document.querySelector('#kt_modal_update_vacation');
                modal.addEventListener('shown.bs.modal', (e) => {
                    Livewire.dispatch('modal.update.vacation', [e.relatedTarget.getAttribute('data-vacation-id')]);
                });
            });

            document.addEventListener('livewire:initialized', function () {
                Livewire.on('success', function (e) {
                    $('#kt_modal_update_vacation').modal('hide');
                    Livewire.dispatch('vacation-deleted');
                });

                initActiveTab();
                Livewire.hook('morph.updated', ({el, component}) => {
                    if (el.id === 'kt_tab_pane_2') {
                        initActiveTab();
                    }
                });
            });
        </script>
@endpush