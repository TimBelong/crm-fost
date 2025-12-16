@php use App\Enums\AttendanceWageRatesTypes; @endphp

<div class="modal fade" id="kt_modal_{{$action}}_attendance_wage_rates" tabindex="-1" aria-hidden="true"
    wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_{{$action}}_attendance_wage_rates_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __(ucwords($action) . ' Rate') }}
                </h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                    {!! getIcon('cross', 'fs-1') !!}
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body px-5 my-7">
                <!--begin::Form-->
                <form id="kt_modal_{{$action}}_attendance_wage_rates_form" class="form" action="#" wire:submit="save">
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" style="max-height: 70vh;">

                        <!--begin::Input group - Visit Type-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="visit_type_id_select" class="required fw-semibold fs-6 mb-2">
                                {{ __('Visit type') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select wire:model="form.visit_type_id"
                                class="form-select form-select-sm form-select-solid" 
                                data-control="select2"
                                data-action="{{$action}}"
                                data-route="{{ route('visit-types.list') }}"
                                data-dropdown-parent="#kt_modal_{{$action}}_attendance_wage_rates"
                                data-event-name="attendance_wage_rates.change.visit_type"
                                data-event-name-unselect="attendance_wage_rates.unselect.visit_type"
                                data-placeholder="{{__('Select visit type')}}" 
                                data-allow-clear="true"
                                name="form.visit_type_id"
                                data-hide-search="false">
                                <option value="{{$form->getVisitTypeId()}}" selected="selected">
                                    {{ $form->getVisitType()?->getTitle() ?? '' }}
                                </option>
                            </select>
                            <!--end::Input-->
                            @error('form.visit_type_id')
                            <span class="text-danger">{{ __($message) }}</span> @enderror
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group - Type-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="type_select" class="required fw-semibold fs-6 mb-2">
                                {{ __('Type') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select wire:model="form.type"
                                class="form-select form-select-sm form-select-solid" data-control="select2"
                                data-event-name="attendance_wage_rates.change.type" name="form.type"
                                data-placeholder="{{__('Select type')}}" data-allow-clear="true"
                                data-dropdown-parent="#kt_modal_{{$action}}_attendance_wage_rates">
                                <option value="">{{ __('Select type') }}</option>
                                @foreach(AttendanceWageRatesTypes::listData() as $typeValue => $typeLabel)
                                    <option value="{{ $typeValue }}" {{ $form->getType() === $typeValue ? 'selected' : '' }}>
                                        {{ $typeLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <!--end::Input-->
                            @error('form.type')
                            <span class="text-danger">{{ __($message) }}</span> @enderror
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group - Amount-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label for="amount_input" class="required fw-semibold fs-6 mb-2">
                                {{ __('Amount') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input id="amount_input" class="form-control form-control-sm form-control-solid"
                                type="number" step="0.01" min="0" placeholder="{{__('Enter amount')}}"
                                wire:model="form.amount" name="form.amount">
                            <!--end::Input-->
                            @error('form.amount')
                            <span class="text-danger">{{ __($message) }}</span> @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group - Is Active-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-6 mb-2">
                                {{ __('Status') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <div class="form-check form-switch form-check-custom form-check-solid">
                            <input type="checkbox" 
                                wire:model="form.is_active" 
                                name="form.is_active"
                                id="is_active_toggle"
                                class="form-check-input" 
                                value="1" {{ $form->getIsActive() ? 'checked' : '' }} />
                                <label class="form-check-label" for="is_active_toggle">
                                    {{ __('Active') }}
                                </label>
                            </div>
                            <!--end::Input-->
                            @error('form.is_active')
                            <span class="text-danger">{{ __($message) }}</span> @enderror
                        </div>
                        <!--end::Input group-->

                        <!--begin::Input group - Update Employee Rates (only for existing visit types)-->
                        @if($visitTypeExists)
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-6 mb-2">
                                {{ __('Update Employee Rates') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <div class="form-check form-switch form-check-custom form-check-solid">
                                <input type="checkbox" 
                                    wire:model.boolean="form.update_employee_rates" 
                                    name="form.update_employee_rates"
                                    id="update_employee_rates_toggle"
                                    class="form-check-input" />
                                <label class="form-check-label" for="update_employee_rates_toggle">
                                    {{ __('Update all employee wage rates with this amount') }}
                                </label>
                            </div>
                            <!--end::Input-->
                            <div class="form-text text-warning mt-2">
                                <i class="bi bi-exclamation-triangle"></i>
                                {{ __('Warning: This will overwrite all individual employee rates for this visit type') }}
                            </div>
                            @error('form.update_employee_rates')
                            <span class="text-danger">{{ __($message) }}</span> @enderror
                        </div>
                        @endif
                        <!--end::Input group-->
                    </div>
                    <!--end::Scroll-->

                    <!--begin::Actions-->
                    <div class="text-center pt-15">
                        <button type="reset" class="btn btn-sm btn-light me-3" data-bs-dismiss="modal"
                            aria-label="Close" wire:loading.attr="disabled">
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

@push('scripts')
    <script>
        document.addEventListener('livewire:init', function () {
            const selectElement = document.getElementById('visit_type_id_select');
            if (selectElement) {
                $(selectElement).on('change', function (e) {
                    @this.set('form.visit_type_id', e.target.value);
                });
            }

            Livewire.on('success', function () {
                if (selectElement) {
                    $(selectElement).val(null).trigger('change');
                }
            });
        });
    </script>
@endpush