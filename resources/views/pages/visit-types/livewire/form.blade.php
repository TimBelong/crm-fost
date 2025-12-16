<div class="modal fade" id="kt_modal_{{$action}}_visit_type" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}_visit_type_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Visit Type') }}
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
                <form id="kt_modal_{{$action}}_visit_type_form" class="form" action="#" wire:submit="save">
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="visit_type_number_input" class="required fw-semibold fs-6 mb-2">
                                {{ __('Number') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input id="visit_type_number_input"
                                   type="text"
                                   class="form-control form-control-sm form-control-solid"
                                   placeholder="{{__('Enter number')}}"
                                   wire:model="form.number"
                                   name="form.number">
                            <!--end::Input-->
                            @error('form.number')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="visit_type_title_input" class="required fw-semibold fs-6 mb-2">
                                {{ __('Title') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input id="visit_type_title_input"
                                   type="text"
                                   class="form-control form-control-sm form-control-solid"
                                   placeholder="{{__('Enter title')}}"
                                   wire:model="form.title"
                                   name="form.title">
                            <!--end::Input-->
                            @error('form.title')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="form-check form-switch form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" wire:model="form.is_active" value="1"/>
                                <span class="form-check-label fw-semibold text-muted">
                                    {{ __('Is Active') }}
                                </span>
                            </label>
                            <!--end::Label-->
                            @error('form.is_active')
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

