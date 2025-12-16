@php use App\Livewire\Forms\ClientForm;use App\Models\Clients; @endphp
@php
    /**
     * @var Clients $client
     * @var ClientForm $form
     */
@endphp
<div wire:key="updateClientForm">
    <div class="row mb-10">
        <div class="col-lg-4">
            <div class="card">
                <!--begin::Form-->
                <form id="update_client_form" class="card-body px-2" action="#" wire:submit="save">
                    <div class="row">
                        <div class="col-lg-12">
                            <!--begin::Input group-->
                            <div class="fv-row mb-3">
                                <!--begin::Label-->
                                <label class="required fw-semibold fs-6 mb-2">
                                    {{ __('Name') }}
                                </label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text"
                                       wire:model="form.name"
                                       name="name"
                                       class="form-control form-control-solid mb-3 mb-lg-0"
                                       placeholder="{{ __('Name') }}"/>
                                <!--end::Input-->
                                @error('form.name')
                                <span class="text-danger">{{ __($message) }}</span>
                                @enderror
                            </div>
                            <!--end::Input group-->
                            <!--begin::Input group-->
                            <div class="fv-row mb-3">
                                <!--begin::Label-->
                                <label class="required fw-semibold fs-6 mb-2">
                                    {{ __('Email for notifications') }}
                                </label>
                                <!--end::Label-->
                                <!--begin::Input-->
                                <input type="text"
                                       wire:model="form.email"
                                       name="email"
                                       class="form-control form-control-solid mb-3 mb-lg-0"
                                       placeholder="{{ __('Email for notifications') }}"/>
                                <!--end::Input-->
                                @error('form.email')
                                    <span class="text-danger">{{ __($message) }}</span>
                                @enderror
                            </div>
                            <!--end::Input group-->
                            <div class="row">
                                <!--begin::Input-->
                                <div class="row mt-5">
                                    <div class="col-lg-6">
                                        <div class="fv-row mb-3">
                                            <label class="fw-semibold fs-6 mb-2">
                                                {{ __('Email Notifications') }}
                                            </label>
                                            <br>
                                            <div class="mt-5 form-check form-switch">
                                                <input type="checkbox"
                                                       wire:model="form.email_notifications"
                                                       name="email_notifications"
                                                       class="form-check-input"
                                                       value="1"
                                                        {{ $form->email_notifications ? 'checked' : '' }}/>
                                            </div>
                                            @error('form.email_notifications')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-lg-6">
                                        <div class="fv-row mb-3">
                                            <label class="fw-semibold fs-6 mb-2">
                                                {{ __('Push Notifications') }}
                                            </label>
                                            <br>
                                            <div class="mt-5 form-check form-switch">
                                                <input type="checkbox"
                                                       wire:model="form.push_notifications"
                                                       name="push_notifications"
                                                       class="form-check-input"
                                                       value="1"
                                                        {{ $form->push_notifications ? 'checked' : '' }}/>
                                            </div>
                                            @error('form.push_notifications')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    {{--                                    <div class="col-lg-6">--}}
                                    {{--                                        <div class="fv-row mb-3">--}}
                                    {{--                                            <label class="fw-semibold fs-6 mb-2">--}}
                                    {{--                                                {{ __('SMS Notifications') }}--}}
                                    {{--                                            </label>--}}
                                    {{--                                            <br>--}}
                                    {{--                                            <div class=" mt-5 form-check form-switch">--}}
                                    {{--                                                <input type="checkbox"--}}
                                    {{--                                                       wire:model="form.sms_notifications"--}}
                                    {{--                                                       name="sms_notifications"--}}
                                    {{--                                                       class="form-check-input"--}}
                                    {{--                                                       value="1"--}}
                                    {{--                                                        {{ $form->sms_notifications ? 'checked' : '' }}/>--}}
                                    {{--                                            </div>--}}
                                    {{--                                            @error('form.email_notifications')--}}
                                    {{--                                            <span class="text-danger">{{ $message }}</span>--}}
                                    {{--                                            @enderror--}}
                                    {{--                                        </div>--}}
                                    {{--                                    </div>--}}

                                </div>
                                <!--end::Input group-->
                            </div>
                        </div>
                        <!--begin::Actions-->
                        <div class="text-center pt-15">
                            <button type="reset"
                                    class="btn btn-light me-3"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"
                                    wire:loading.attr="disabled">
                                {{__('Discard')}}
                            </button>
                            <button id="update-client-button" type="submit" class="btn btn-primary">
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
                    </div>
                </form>
                <!--end::Form-->
            </div>
        </div>
    </div>
</div>

