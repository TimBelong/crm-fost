@php use App\Models\Employees; use App\Livewire\Forms\EmployeeForm; use App\Enums\EmployeeRoles; use App\Enums\FileTypes; use Illuminate\Support\Str; @endphp
@php
    /**
     * @var Employees $employee
     * @var EmployeeForm $form
     */
@endphp

<div class="modal fade" id="kt_modal_{{$action}}_employee" tabindex="-1" data-bs-keyboard="false" aria-hidden="true"
     wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}_employee_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Employee') }}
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
                <div class="tab-content" id="formTabsContent">
                    <!--begin::Form-->
                    <form id="kt_modal_{{$action}}_employee_form" class="form" action="#" wire:submit="save"
                          wire:ignore.self>
                        <input type="hidden" wire:model="form.client_branch_id" name="client_branch_id"/>
                        <!--begin::Scroll-->
                        <div class="row scroll-y px-5 px-lg-10"
                             id="kt_modal_{{$action}}_employee_scroll">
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
                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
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
                                <div class="fv-row mb-3 col-lg-6 @if($isSupplier === true) d-none @endif">
                                    <!--begin::Label-->
                                    <label for="employees_companies_select"
                                           class="fw-semibold fs-7 mb-1 text-nowrap">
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
                                <div class="fv-row mb-3 col-lg-6 @if($isSupplier === false) d-none @endif">
                                    <!--begin::Label-->
                                    <label for="employees_suppliers_select"
                                           class="fw-semibold fs-7 mb-1 text-nowrap">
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
                            <!--begin::Input group-->
                            <div class="fv-row mb-3 col-lg-6">
                                <!--begin::Label-->
                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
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
                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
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
                            <!--begin::ID Document upload button-->
                            <div class="fv-row mb-3 col-lg-12">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <div id="idDocDzButton" class="btn btn-sm btn-light-primary"
                                         role="button"
                                         data-plugin="dropzone"
                                         data-upload-route="{{ route('files.store') }}"
                                         data-file-type="{{ FileTypes::EMPLOYEE_ID_DOC }}"
                                         data-complete-event="planning.id-doc-file.uploaded"
                                         data-after-complete-event=""
                                         data-block-ui-selector="#idDocDzBlockTarget">
                                        {!! getIcon('plus', 'fs-7 me-2') !!} {{ __('Upload ID Document') }}
                                    </div>
                                    <div id="idDocDzBlockTarget" class="u-blockui-target-1px"></div>
                                    <span id="idDocInlineLoader"
                                          class="id-doc-inline-loader spinner-border spinner-border-sm text-primary"
                                          role="status" aria-hidden="true"></span>
                                </div>
                            </div>
                            @if(!empty($employeeIdDocFile))
                                <div class="col-12 my-3">
                                    <div class="d-flex align-items-center">
                                        <div class="file-icon-container p-3 me-3 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-file-alt text-secondary fs-5"></i>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <h6 class="card-title mb-0 text-truncate">{{ Str::limit($employeeIdDocFile->getName(), 30) }}</h6>
                                            <small class="text-muted">{{ strtoupper($employeeIdDocFile->getExtension()) }} {{ __('file') }}</small>
                                        </div>
                                        <a href="{{ $employeeIdDocFile->getFullUrl() }}" target="_blank"
                                           class="btn btn-icon btn-sm btn-light ms-2">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </div>
                                </div>
                            @endif
                            <!--end::ID Document upload button-->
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

            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>