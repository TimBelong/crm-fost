<div class="modal fade" id="kt_modal_{{$action}}_materials" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}__materials_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Materials') }}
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
                <form id="kt_modal_{{$action}}_materials_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.name" name="name"/>
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="materials_name_select" class="required fw-semibold fs-6 mb-2">
                                {{ __('Name') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid form-control input"
                                   placeholder="{{__('Add material name')}}"
                                   wire:model="form.name"
                                   name="form.name">
                            </input>
                            <!--end::Input-->
                            @error('form.name')
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                    </div>
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-6 mb-2">
                                {{ __('Package size') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid form-control input"
                                   placeholder="{{__('Package size')}}"
                                   wire:model="form.package_size"
                                   name="form.package_size">
                            </input>
                            <!--end::Input-->
                            @error('form.package_size')
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                    </div>
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-6 mb-2">
                                {{ __('Package price') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid form-control input"
                                   placeholder="{{__('Package price')}}"
                                   wire:model="form.package_price"
                                   name="form.package_price">
                            </input>
                            <!--end::Input-->
                            @error('form.package_price')
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                    </div>
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-6 mb-2">
                                {{ __('Package absolute size') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid form-control input"
                                   placeholder="{{__('Package absolute size')}}"
                                   wire:model="form.package_absolute_size"
                                   name="form.package_absolute_size">
                            </input>
                            <!--end::Input-->
                            @error('form.package_absolute_size')
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                    </div>
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-6 mb-2">
                                {{ __('Package absolute price') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid form-control input"
                                   placeholder="{{__('Package absolute price')}}"
                                   wire:model="form.package_absolute_price"
                                   name="form.package_absolute_price">
                            </input>
                            <!--end::Input-->
                            @error('form.package_absolute_price')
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