@php use App\Livewire\Forms\EmployeeVacationsForm;use App\Models\EmployeesVacation; use App\Enums\VisitTypes; @endphp
@php
    /**
     * @var EmployeesVacation $vacation
     * @var EmployeeVacationsForm $form
     */
@endphp
<div class="modal fade" id="kt_modal_update_vacation" tabindex="-1" data-bs-keyboard="false" aria-hidden="true"
     wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_update_vacation_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __('Update Employee Vacation') }}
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
                <form id="kt_modal_update_vacation_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.client_branch_id" name="client_branch_id"/>
                    <!--begin::Scroll-->
                    <div class="row" id="kt_modal_update_vacation_scroll">
                        <div class="fv-row mb-3 col-lg-6">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                {{ __('Vacation from') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid"
                                   placeholder="{{ __('Pick a date') }}"
                                   data-plugin="flatpickr"
                                   data-control="datepicker"
                                   id="employee_vacation_from"
                                   data-saved-date="{{ $form->getFrom() }}"
                                   data-event-name="employee.change.vacation_from"
                                   wire:model="form.from"
                                   name="from"
                                   value="{{ $form->getFrom() }}"/>
                            <!--end::Input-->
                            @error('form.from')
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>

                        <div class="fv-row mb-3 col-lg-6">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                {{ __('Vacation to') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid"
                                   placeholder="{{ __('Pick a date') }}"
                                   data-plugin="flatpickr"
                                   data-control="datepicker"
                                   id="employee_vacation_to"
                                   data-saved-date="{{ $form->getTo() }}"
                                   data-event-name="employee.change.vacation_to"
                                   wire:model="form.to"
                                   name="to"
                                   value="{{ $form->getTo() }}"/>
                            <!--end::Input-->
                            @error('form.to')
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>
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