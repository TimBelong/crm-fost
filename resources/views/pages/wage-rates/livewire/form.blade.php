<div class="modal fade" id="kt_modal_{{$action}}_wage_rates" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-900px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}_wage_rates_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Wage rates') }}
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
                <form id="kt_modal_{{$action}}_wage_rates_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.name" name="name"/>
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" style="max-height: 70vh;">
                        
                        <!-- Basic Information -->
                        <div class="card mb-5">
                            <div class="card-header">
                                <h5 class="card-title mb-0">{{ __('Basic Information') }}</h5>
                            </div>
                            <div class="card-body">
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label for="wage_rate_name_select" class="required fw-semibold fs-6 mb-2">
                                        {{ __('Name') }}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input  id="wage_rate_name_select"
                                            class="form-control form-control-sm form-control-solid form-control input"
                                            type="text"
                                            placeholder="{{__('Add wage rate name')}}"
                                            wire:model="form.name"
                                            name="form.name" >
                                    </input>
                                    <!--end::Input-->
                                    @error('form.name')
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->
                                <!--begin::Input group-->
                                <div class="fv-row mb-7">
                                    <!--begin::Label-->
                                    <label for="wage_rate_amount_select" class="required fw-semibold fs-6 mb-2">
                                        {{ __('Amount (CZK/hour)') }}
                                    </label>
                                    <!--end::Label-->
                                    <!--begin::Input-->
                                    <input  id="wage_rate_amount_select"
                                            class="form-control form-control-sm form-control-solid form-control input"
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            placeholder="{{__('Add wage rate amount')}}"
                                            wire:model="form.amount"
                                            name="form.amount">
                                    </input>
                                    <!--end::Input-->
                                    @error('form.amount')
                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                </div>
                                <!--end::Input group-->

                            </div>
                        </div>

                        <!-- Rules Management -->
                        <div class="card mb-5">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">{{ __('Wage Rate Rules') }}</h5>
                                <button type="button" class="btn btn-sm btn-primary" wire:click="addRule">
                                    <i class="fas fa-plus"></i> {{ __('Add Rule') }}
                                </button>
                            </div>
                            <div class="card-body">
                                @if(empty($form->rules))
                                    <div class="alert alert-info">
                                        <strong>{{ __('No rules defined') }}</strong><br>
                                        {{ __('Add rules to define when this wage rate applies. Rules can specify time ranges, weekdays, holidays, emergencies, and more.') }}
                                    </div>
                                @else
                                    @foreach($form->rules as $rule)
                                        <livewire:wage-rates.wage-rate-rule-component 
                                            :rule="$rule" 
                                            :key="$rule['id']"
                                            wire:key="rule-{{ $rule['id'] }}"
                                            @rule-updated="$refresh"
                                            @rule-removed="$refresh" />
                                    @endforeach
                                @endif
                            </div>
                        </div>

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
