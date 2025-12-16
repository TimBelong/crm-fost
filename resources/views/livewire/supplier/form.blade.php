@php use App\Livewire\Forms\SupplierForm;use App\Models\Suppliers; @endphp
@php
    /**
     * @var Suppliers $supplier
     * @var SupplierForm $supplierForm
     */
@endphp
<div class="modal fade" id="kt_modal_{{$action}}_supplier" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}_supplier_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Supplier') }}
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
                <form id="kt_modal_{{$action}}_supplier_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.company_id" name="company_id"/>
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_{{$action}}_supplier_scroll">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">
                                {{ __('Company Name') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" wire:model="form.company_name" name="company_name"
                                   class="form-control form-control-solid mb-3 mb-lg-0"
                                   placeholder="{{ __('Company Name') }}"/>
                            <!--end::Input-->
                            @error('form.company_name')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">
                                {{ __('Activity') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" wire:model="form.activity" name="activity"
                                   class="form-control form-control-solid mb-3 mb-lg-0"
                                   placeholder="{{ __('Activity') }}"/>
                            <!--end::Input-->
                            @error('form.activity')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">
                                {{ __('Contact person') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" wire:model="form.contact_person" name="contact_person"
                                   class="form-control form-control-solid mb-3 mb-lg-0"
                                   placeholder="{{ __('Contact person') }}"/>
                            <!--end::Input-->
                            @error('form.contact_person')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">
                                {{ __('Phone') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" wire:model="form.phone" name="phone"
                                   class="form-control form-control-solid mb-3 mb-lg-0"
                                   placeholder="{{ __('Phone') }}"/>
                            <!--end::Input-->
                            @error('form.phone')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">
                                {{ __('Email') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="email" wire:model="form.email" name="email"
                                   class="form-control form-control-solid mb-3 mb-lg-0"
                                   placeholder="{{ __('Email') }}"/>
                            <!--end::Input-->
                            @error('form.email')
                            <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Scroll-->
                    <!--begin::Actions-->
                    <div class="text-center pt-15">
                        <button type="reset"
                                class="btn btn-light me-3"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                                wire:loading.attr="disabled">
                            {{__('Discard')}}
                        </button>
                        <button type="submit" class="btn btn-primary">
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