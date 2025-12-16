@php use App\Models\Clients; @endphp
@php
    /**
     * @var Clients $client
     */
@endphp
<div class="modal fade" id="kt_modal_{{$action}}_service" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}_service_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Service') }}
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
                <form id="kt_modal_{{$action}}_service_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.company_id" name="company_id"/>
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_{{$action}}_service_scroll">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="required fw-semibold fs-6 mb-2">
                                {{ __('Name') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text" wire:model="form.name" name="name"
                                   class="form-control form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Name') }}"/>
                            <!--end::Input-->
                            @error('form.name')
                            <span class="text-danger">{{ __($message) }}</span> @enderror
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