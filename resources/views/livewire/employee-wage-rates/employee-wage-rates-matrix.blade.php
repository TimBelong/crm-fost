@php use App\Enums\AttendanceWageRatesTypes; @endphp
<div class="employee-wage-rates-matrix">
    <!--begin::Header-->
    <div class="d-flex justify-content-between align-items-center mb-5">

        <div class="d-flex align-items-center justify-content-start gap-3">
            <!--begin::Search-->
            <div class="position-relative">
                <i class="ki-duotone ki-magnifier fs-3 position-absolute top-50 translate-middle-y ms-4">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" wire:model.live.debounce.300ms="searchTerm"
                    class="form-control form-control-sm form-control-solid w-250px ps-12"
                    placeholder="{{ __('Search employees...') }}">
                <div wire:loading wire:target="searchTerm"
                    class="position-absolute top-50 end-0 translate-middle-y me-3">
                    <span class="spinner-border spinner-border-sm text-primary" role="status">
                        <span class="visually-hidden">{{ __('Loading...') }}</span>
                    </span>
                </div>
            </div>
            <!--end::Search-->
        </div>
    </div>
    <!--end::Header-->
    <!--begin::Modals-->
    <livewire:attendance-wage-rates.add-attendance-wage-rates-modal></livewire:attendance-wage-rates.add-attendance-wage-rates-modal>
    <!--end::Modals-->
    @if($employees->isEmpty())
        <!--begin::Empty state-->
        <div class="text-center py-10">
            <div class="mb-5">
                {!! getIcon('user', 'fs-3x text-gray-400') !!}
            </div>
            <h3 class="text-gray-600 fw-bold mb-2">{{ __('No employees found') }}</h3>
            <p class="text-gray-400 fs-6">{{ __('Try adjusting your search criteria') }}</p>
        </div>
    @else
        <!--begin::Matrix wrapper-->
        <div class="matrix-wrapper">
            <!--begin::Matrix container-->
            <div class="matrix-container">
                <!--begin::Matrix table-->
                <div class="matrix-table">
                    <!--begin::Header row-->
                    <div class="matrix-row matrix-header">
                        <!--begin::Employee header cell-->
                        <div class="matrix-cell header-cell employee-cell sticky-cell">
                            <div class="d-flex align-items-center">
                                {!! getIcon('user', 'fs-4 text-primary me-2') !!}
                                <span class="fw-bold fs-6">{{ __('Employee') }}</span>
                            </div>
                        </div>
                        <!--end::Employee header cell-->

                        <!--begin::Visit type header cells-->
                        @foreach($visitTypes as $visitType)
                            <div class="matrix-cell header-cell visit-type-cell"
                                title="{{ $visitType->visitType->getTitle() }}">
                                <div class="visit-type-header">
                                    <div class="visit-type-number badge badge-light-primary mb-1">
                                        {{ $visitType->visitType->getNumber() }}
                                    </div>
                                    <div class="visit-type-title text-truncate">
                                        {{ $visitType->visitType->getTitle() }}
                                    </div>
                                    <div class="visit-type-default-rate text-muted fs-7">
                                        {{ number_format($visitType->amount, 2) }} <span class="text-gray-500">{{ AttendanceWageRatesTypes::getSuffix($visitType->getType()) }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <!--end::Visit type header cells-->

                        <!--begin::Add button cell-->
                        <div class="matrix-cell header-cell add-button-cell">
                            <button type="button" class="btn btn-sm btn-icon btn-light-primary add-wage-rate-btn"
                                data-bs-toggle="modal" data-bs-target="#kt_modal_add_attendance_wage_rates"
                                title="{{ __('Add Rate') }}">
                                {!! getIcon('plus', 'fs-3') !!}
                            </button>
                        </div>
                        <!--end::Add button cell-->
                    </div>
                    <!--end::Header row-->

                    <!--begin::Data rows-->
                    @foreach($employees as $employee)
                        <div class="matrix-row data-row" wire:key="employee-{{ $employee->getId() }}-{{ $refreshCount }}"
                            x-data="employeeWageRateRow({{ $employee->getId() }}, @js($this->getEmployeeRates($employee->getId())))">
                            <!--begin::Employee cell-->
                            <div class="matrix-cell employee-cell sticky-cell py-0">
                                <div class="employee-info py-2">
                                    <span class="employee-id text-muted d-inline-block">{{ $employee->getId() }}</span>
                                    <span class="mx-2 text-muted">|</span>
                                    <span class="employee-name fw-bold text-gray-800">{{ $employee->getFullName() }}</span>
                                </div>
                            </div>
                            <!--end::Employee cell-->

                            <!--begin::Wage rate cells-->
                            @foreach($visitTypes as $visitType)
                                @php $vId = $visitType->getVisitTypeId(); @endphp
                                <div class="matrix-cell input-cell" wire:key="rate-{{ $employee->getId() }}-{{ $vId }}">
                                    <div class="wage-rate-input-wrapper">
                                        <input type="number" class="form-control form-control-sm wage-rate-input" step="1" min="0"
                                            :value="rates[{{ $vId }}]" :disabled="loading[{{ $vId }}]"
                                            @change="updateRate({{ $vId }}, $event.target.value)">
                                        <div class="custom-indicator" x-show="rates[{{ $vId }}]" x-cloak>
                                            <i class="bi bi-check-circle-fill text-success fs-8"></i>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <!--end::Wage rate cells-->

                            <!--begin::Empty cell for alignment-->
                            <div class="matrix-cell add-button-cell"></div>
                            <!--end::Empty cell for alignment-->
                        </div>
                    @endforeach
                    <!--end::Data rows-->
                </div>
                <!--end::Matrix table-->
            </div>
            <!--end::Matrix container-->
        </div>
        <!--end::Matrix wrapper-->
    @endif

    <!--begin::Loading overlay-->
    <div wire:loading wire:target="searchTerm,refreshMatrix,loadData" class="loading-overlay">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">{{ __('Loading...') }}</span>
        </div>
    </div>
    <!--end::Loading overlay-->
</div>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('employeeWageRateRow', (employeeId, initialRates) => ({
                rates: initialRates,
                loading: {},

                updateRate(visitTypeId, value) {
                    this.loading[visitTypeId] = true;
                    this.rates[visitTypeId] = value;

                    this.$wire.updateWageRate(employeeId, visitTypeId, value)
                        .then(() => {
                            this.loading[visitTypeId] = false;
                        })
                        .catch(() => {
                            this.loading[visitTypeId] = false;
                        });
                }
            }));
        });

        document.addEventListener('livewire:init', function () {
            const addModal = document.querySelector('#kt_modal_add_attendance_wage_rates');
            addModal.addEventListener('show.bs.modal', function () {
                Livewire.dispatch('modal.add.attendance_wage_rates');
            });

            Livewire.on('success', function () {
                const bootstrapModal = bootstrap.Modal.getInstance(addModal);
                bootstrapModal.hide();
                Livewire.dispatch('refreshMatrix');
            });
        });
    </script>
@endpush