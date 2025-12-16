@php use App\Models\Tickets; use App\Livewire\Forms\TicketForm; use App\Models\Employees; use App\Enums\TicketStatuses; @endphp
@php
    /**
     * @var Tickets $ticket
     * @var TicketForm $form
     * @var Employees $employee
     */
@endphp
<div class="modal fade" id="kt_modal_extend_due_date" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_extend_due_date_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __( 'Extend due date') }}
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
                <form id="kt_modal_extend_due_date_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.company_id" name="company_id"/>
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_extend_due_date_scroll">
                        <!--begin::Input group-->
                        <div class="fv-row mb-3"
                             id="due_date_container">
                            <!--begin::Label-->
                            <label for="due_date_datepicker" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                {{ __('Due date') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid"
                                   placeholder="{{ __('Pick a date') }}"
                                   id="due_date_datepicker"
                                   data-plugin="flatpickr"
                                   data-saved-date="{{ $form->getDueDateTz() }}"
                                   data-control="datetime-picker"
                                   data-event-name="tickets.change.due_date"
                                   wire:model="form.due_date"
                                   name="form.due_date"/>
                            <!--end::Input-->
                            @error('form.due_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Scroll-->
                    <!--begin::Actions-->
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
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>

