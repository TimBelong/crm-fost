@php use App\Livewire\Forms\VisitForm; @endphp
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
                    {{ __('Next visit') }}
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
                        <div class="col-6 mb-10">
                            <div class="fs-6 text-gray-800 fw-bold border border-gray-300 border-dashed rounded py-3 px-4">
                                <div class="">
                                    {{$parentVisitDate}}
                                </div>
                                <div class="fw-semibold text-gray-500">{{ __('Previous visit date') }}</div>
                            </div>

                        </div>
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-6 mb-2">
                                {{ __('New visit date') }}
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
                            @error('form.date')
                            <span class="text-danger">{{ $message }}</span> @enderror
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