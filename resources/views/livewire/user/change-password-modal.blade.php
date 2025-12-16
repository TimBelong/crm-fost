<div class="modal fade" id="kt_modal_update_password" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">{{ __('Update Password') }}</h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-duotone ki-cross fs-1">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body scroll-y mx-5 mx-xl-15 my-7">
                <!--begin::Form-->
                <form id="kt_modal_update_password_form" class="form" action="#" wire:submit="save">
                    <!--begin::Input group=-->
                    <div class="fv-row mb-7">
                        <label class="required form-label fs-7 mb-1">{{ __('Current Password') }}</label>
                        <input class="form-control form-control-sm form-control-solid"
                               type="password"
                               placeholder="{{ __('Current password') }}"
                               wire:model.live="current_password"
                               name="current_password"
                               autocomplete="off" />
                        <!--end::Input-->
                        @error('current_password')
                        <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <!--end::Input group=-->
                    <!--begin::Input group-->
                    <div class="mb-7 fv-row" data-kt-password-meter="true">
                        <!--begin::Wrapper-->
                        <div class="mb-1">
                            <!--begin::Label-->
                            <label class="form-label fw-semibold fs-7 mb-1">{{ __('New Password') }}</label>
                            <!--end::Label-->
                            <!--begin::Input wrapper-->
                            <div class="position-relative mb-2">
                                <input class="form-control form-control-sm form-control-solid"
                                       type="password"
                                       placeholder="New password"
                                       wire:model.live="new_password"
                                       name="new_password"
                                       autocomplete="off" />
                                <!--end::Input-->
                                @error('new_password')
                                <span class="text-danger">{{ $message }}</span> @enderror
                                <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2" data-kt-password-meter-control="visibility">
                                    <i class="ki-duotone ki-eye-slash fs-1">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                        <span class="path4"></span>
                                    </i>
                                    <i class="ki-duotone ki-eye d-none fs-1">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                </span>
                            </div>
                            <!--end::Input wrapper-->
                            <!--begin::Meter-->
                            <div class="d-flex align-items-center mb-3" data-kt-password-meter-control="highlight">
                                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px me-2"></div>
                                <div class="flex-grow-1 bg-secondary bg-active-success rounded h-5px"></div>
                            </div>
                            <!--end::Meter-->
                        </div>
                        <!--end::Wrapper-->
                        <!--begin::Hint-->
                        <div class="text-muted">{{ __('Use 8 or more characters with a mix of letters, numbers & symbols.') }}</div>
                        <!--end::Hint-->
                    </div>
                    <!--end::Input group=-->
                    <!--begin::Input group=-->
                    <div class="fv-row mb-7">
                        <label class="form-label fw-semibold fs-7 mb-1">{{ __('Confirm New Password') }}</label>
                        <input class="form-control form-control-sm form-control-solid"
                               type="password"
                               placeholder="{{ __('Confirm password') }}"
                               wire:model.live="confirm_password"
                               name="confirm_password"
                               autocomplete="off" />
                        <!--end::Input-->
                    </div>
                    <!--end::Input group=-->
                    <!--begin::Actions-->
                    <div class="text-center pt-10">
                        <button type="reset"
                                class="btn btn-sm btn-light me-2"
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