@php
    use Spatie\Permission\Models\Role;
   /**
    * @var Role[] $allRoles
    */
@endphp
<div class="modal fade" id="kt_modal_edit_user_role" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_edit_user_role_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __('Edit User') }}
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
                <form id="kt_modal_edit_user_role_form" class="form" action="#" wire:submit="update"
                      enctype="multipart/form-data">
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_edit_user_role_scroll"
                         data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-max-height="auto"
                         data-kt-scroll-dependencies="#kt_modal_edit_user_role_header"
                         data-kt-scroll-wrappers="#kt_modal_edit_user_role_scroll" data-kt-scroll-offset="300px">
                        <!--begin::Input group-->
                        <div class="mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-7 mb-3">
                                {{ __('Roles') }}
                            </label>
                            <!--end::Label-->
                            @error('role')
                            <span class="text-danger">{{ $message }}</span> @enderror
                            <!--begin::Roles-->
                            @foreach($allRoles as $role)
                                <!--begin::Input row-->
                                <div class="d-flex fv-row mb-2">
                                    <!--begin::Radio-->
                                    <div class="form-check form-check-custom form-check-solid">
                                        <!--begin::Input-->
                                        <input class="form-check-input me-3"
                                               id="kt_modal_update_role_option_{{ $role->name }}"
                                               wire:model="roles"
                                               type="checkbox"
                                               value="{{ $role->name }}"
                                               name="{{ $role->name }}"/>
                                        <!--end::Input-->
                                        <!--begin::Label-->
                                        <label class="form-check-label"
                                               for="kt_modal_update_role_option_{{ $role->name }}">
                                            <div class="fw-bold text-gray-800">
                                                {{ ucwords($role->name) }}
                                            </div>
                                            <div class="text-gray-600">
                                                {{ $role->description }}
                                            </div>
                                        </label>
                                        <!--end::Label-->
                                    </div>
                                    <!--end::Radio-->
                                </div>
                                <!--end::Input row-->
                            @endforeach
                            <!--end::Roles-->
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Scroll-->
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