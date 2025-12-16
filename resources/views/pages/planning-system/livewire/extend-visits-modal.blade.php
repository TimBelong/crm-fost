@php use App\Enums\VisitTypes;use App\Livewire\Forms\VisitForm; @endphp
<div class="modal fade" id="kt_modal_extend_visits" tabindex="-1" data-bs-keyboard="false" aria-hidden="true"
     wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_extend_visit_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">{{ __('Extend Visits') }}</h2>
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
                <form id="kt_modal_extend_visit_form" class="form" action="#" wire:submit="extendVisits">

                    <!--begin::Copy shift toggle-->
                    <div class="d-flex align-items-center mb-5">
                        <div class="form-check form-switch form-check-custom form-check-solid">
                            <input class="form-check-input"
                                   type="checkbox"
                                   id="copyShiftToggle"
                                   wire:model.live="copyShift"/>
                            <label class="form-check-label fw-semibold text-gray-700 fs-6 ms-3" for="copyShiftToggle">
                                {{ __('Copy shift to selected day') }}
                            </label>
                        </div>
                    </div>
                    <!--end::Copy shift toggle-->

                    <!--begin::Shift date picker-->
                    @if($copyShift)
                        <div class="mb-5 p-5 bg-light-primary rounded">
                            <label class="form-label fw-bold">{{ __('New shift date') }}</label>
                            <input class="form-control form-control-solid"
                                   placeholder="{{ __('Pick a date for the new shift') }}"
                                   data-plugin="flatpickr"
                                   data-control="datepicker"
                                   data-saved-date="{{ $newShiftDate }}"
                                   data-event-name="shift.change.date"
                                   wire:model="newShiftDate"
                                   name="shift_date"
                                   value="{{ $newShiftDate }}"/>
                        </div>
                    @endif
                    <!--end::Shift date picker-->

                    <!--begin::Scroll-->
                    <div class="scroll-y mw-600px mh-400px px-3">
                        @if($visits && $visits->isNotEmpty())
                            <!--begin::Info-->
                            @if(!$copyShift)
                                <div class="alert alert-info d-flex align-items-center mb-5">
                                    <i class="ki-duotone ki-information-5 fs-2hx text-info me-4">
                                        <span class="path1"></span>
                                        <span class="path2"></span>
                                        <span class="path3"></span>
                                    </i>
                                    <div class="d-flex flex-column">
                                        <span>{{ __('Select new dates for visits you want to extend') }}</span>
                                    </div>
                                </div>
                            @endif
                            <!--end::Info-->

                            <!--begin::Visits list-->
                            <div class="table-responsive">
                                <table class="table table-row-dashed table-row-gray-300 gy-3">
                                    <thead>
                                    <tr class="fw-bold text-muted">
                                        <th class="min-w-200px">{{ __('Branch') }}</th>
                                        <th class="min-w-150px text-end">{{ __('Date') }}</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($visits as $visit)
                                        <tr>
                                            <td>
                                                <div class="d-flex flex-column justify-content-center">
                                                    <span class="text-gray-800 fw-bold mt-2">
                                                        {{ $visit->clientBranch->getLabel() }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <input class="form-control form-select-sm form-control-solid visit_date_datepicker"
                                                       placeholder="{{ __('Pick a date') }}"
                                                       data-plugin="flatpickr"
                                                       data-control="datepicker"
                                                       data-visit-id="{{ $visit->getId() }}"
                                                       data-event-name="visit.extend.change.visit_date"
                                                       data-action="{{$action}}"
                                                       wire:model="form.date"
                                                       name="date"/>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--end::Visits list-->
                        @else
                            <!--begin::Empty state-->
                            <div class="text-center py-10">
                                <i class="ki-duotone ki-calendar fs-3x text-muted mb-3">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                </i>
                                <div class="text-muted fs-6">{{ __('No visits found') }}</div>
                            </div>
                            <!--end::Empty state-->
                        @endif
                    </div>
                    <!--end::Scroll-->

                    <!--begin::Actions-->
                    <div class="text-center pt-10">
                        <button type="reset"
                                class="btn btn-light me-3"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                                wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="copyShift">
                                    {{ __('Cancel') }}
                                </span>
                                                    <span wire:loading wire:target="copyShift">
                                    <span class="spinner-border spinner-border-sm align-middle"></span>
                                </span>
                        </button>
                        <button type="submit"
                                class="btn btn-primary">
                                <span class="indicator-label" wire:loading.remove wire:target="extendVisits,copyShift">
                                    {{ __('Extend') }}
                                </span>
                                                    <span class="indicator-progress" wire:loading wire:target="extendVisits,copyShift">
                                    {{ __('Please wait...') }}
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