@php use App\Livewire\Forms\ClientBranchForm;use App\Models\Clients;@endphp
@php
    /**
     * @var Clients $client
     * @var ClientBranchForm $form
     */
@endphp
        <!--begin::Form-->
<form id="kt_modal_{{$action}}_client_branch_form" class="form" action="#" wire:submit="save">
    <input type="hidden" wire:model="form.client_id" name="client_id"/>
    <input type="hidden" wire:model="form.company_id" name="company_id"/>
    <!--begin::Scroll-->
    <div class="row">
        <div class="col-12">
            <div class="row scroll-y"
                 id="kt_modal_{{$action}}_client_branch_scroll">
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="required fw-semibold fs-7 mb-1">
                        {{ __('Number') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.number" name="number"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Number') }}"/>
                    <!--end::Input-->
                    @error('form.number')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Name') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.name" name="name"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Name') }}"/>
                    <!--end::Input-->
                    @error('form.name')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="required fw-semibold fs-7 mb-1">
                        {{ __('City') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.city" name="city"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('City') }}"/>
                    <!--end::Input-->
                    @error('form.city')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="required fw-semibold fs-7 mb-1">
                        {{ __('Address') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.address" name="address"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Address') }}"/>
                    <!--end::Input-->
                    @error('form.address')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row">
                    <!--begin::Label-->
                    <label class="required fv-row mb-3">
                        {{ __('Zip') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.zip" name="zip"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Zip') }}"/>
                    <!--end::Input-->
                    @error('form.zip')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Provence') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.provence" name="provence"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Provence') }}"/>
                    <!--end::Input-->
                    @error('form.provence')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('RUN') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.run" name="run"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('RUN') }}"/>
                    <!--end::Input-->
                    @error('form.run')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('LC') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.lc" name="lc"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('LC') }}"/>
                    <!--end::Input-->
                    @error('form.lc')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('GLN') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.gln" name="gln"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('GLN') }}"/>
                    <!--end::Input-->
                    @error('form.gln')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Contact Person') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.contact_person" name="contact_person"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                           placeholder="{{ __('Contact Person') }}"/>
                    <!--end::Input-->
                    @error('form.contact_person')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Email') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.email" name="email"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Email') }}"/>
                    <!--end::Input-->
                    @error('form.email')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Transportation Rate') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select class="form-select form-select-sm form-select-solid client_branch_transportation_select"
                            data-control="select2"
                            data-route="{{ route('transportation.list') }}"
                            data-event-name="client_branch.change.transportation_id"
                            data-placeholder="{{__('Select an option')}}"
                            @if($action === 'add')
                                data-dropdown-parent="#kt_modal_{{$action}}_client_branch"
                                data-action="{{$action}}"
                            @endif
                            wire:model="form.transportation_id"
                            name="form.transportation_id"
                            data-hide-search="true">
                        <option value="{{$form->getTransportationId()}}" selected="selected">
                            {{ $form->getTransportationLabel() }}
                        </option>
                    </select>
                    <!--end::Input-->
                    @error('form.transportation_id')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Phone') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.phone" name="phone"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Phone') }}"/>
                    <!--end::Input-->
                    @error('form.phone')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Mobile') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.mobile" name="mobile"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Mobile') }}"/>
                    <!--end::Input-->
                    @error('form.mobile')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Latitude') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input id="latitude_id" type="text" wire:model="form.latitude" name="latitude"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Latitude') }}"/>
                    <!--end::Input-->
                    @error('form.latitude')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="col-6 fv-row mb-3">
                    <!--begin::Label-->
                    <label class="fw-semibold fs-7 mb-1">
                        {{ __('Longitude') }}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="text" wire:model="form.longitude" name="longitude"
                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0" placeholder="{{ __('Longitude') }}"/>
                    <p class="latitude"></p>
                    <p class="longtitude"></p>
                    <!--end::Input-->
                    @error('form.longitude')
                    <span class="text-danger">{{ $message }}</span> @enderror
                </div>
                <!--end::Input group-->
            </div>
        </div>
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
