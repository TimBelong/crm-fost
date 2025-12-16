@php use App\Livewire\Employees\SearchEmployees; @endphp

@php
    /**
     * @var SearchEmployees $this
     */
@endphp
<div class="card shadow-sm mb-10" wire:ignore.self>
    <div class="card-body">
        <form id="search-form" action="#" wire:submit="search">
            @csrf
            <div class="row">
                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="search_employee_company" class="fw-semibold fs-6 mb-2">
                            {{ __('Company') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <select id='search_employee_company'
                                class="form-select form-select-sm form-select-solid search_employee_company"
                                data-control="select2"
                                data-route="{{ route('companies.list', ['exclude_all' => true]) }}"
                                data-event-name="employee.search.change.company"
                                data-event-name-unselect="employee.search.change.company"
                                data-placeholder="{{__('Select an option')}}"
                                name="employee_company_id"
                                wire:model="employee_company_id"
                                data-hide-search="true">
                            @if($this->getEmployeeCompanyId() !== null)
                                <option value="{{$this->getEmployeeCompanyId()}}" selected="selected">
                                    {{ $this->getCompanyName() }}
                                </option>
                            @else
                                <option></option>
                            @endif
                        </select>
                        <!--end::Input-->
                    </div>
                </div>

                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="employeeFirstName" class="fw-semibold fs-6 mb-2">
                            {{ __('First Name') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="employeeFirstName"
                               name="employee_first_name"
                               wire:model="employee_first_name"
                               placeholder="{{ __('First Name') }}"
                               value="{{$this->getEmployeeFirstName()}}">
                        <!--end::Input-->
                    </div>
                </div>

                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="employeeLastName" class="fw-semibold fs-6 mb-2">
                            {{ __('Last Name') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="employeeLastName"
                               name="employee_last_name"
                               wire:model="employee_last_name"
                               placeholder="{{ __('Last Name') }}"
                               value="{{$this->getEmployeeLastName()}}">
                        <!--end::Input-->
                    </div>
                </div>

                <div class="col-6 col-lg-2 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="employeeEmail" class="fw-semibold fs-6 mb-2">
                            {{ __('Email') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="employeeEmail"
                               name="employee_email"
                               wire:model="employee_email"
                               placeholder="{{ __('Email') }}"
                               value="{{$this->getEmployeeEmail()}}">
                        <!--end::Input-->
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="mx-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label" wire:loading.remove>
                                {{__('Search')}}
                            </span>
                        <span class="indicator-progress" wire:loading>
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                    </button>
                    &nbsp;&nbsp;
                    <button class="btn btn-sm btn-secondary m-btn m-btn--icon" wire:click="resetForm">
                        <span>
                            <span>
                                {{ __('Reset') }}
                            </span>
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:init', function () {
            Livewire.on('employees.search', () => {
                window.LaravelDataTables['employees-table'].ajax.reload();
            });

            Livewire.on('employees.reset', () => {
                resetFormValues('#search-form');
                window.LaravelDataTables['employees-table'].ajax.reload();
            });
        });
    </script>
@endpush