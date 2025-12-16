<div id="kt_drawer_invoice_item" class="bg-white"
     data-kt-drawer="true"
     data-kt-drawer-activate="true"
     data-kt-drawer-close="#kt_drawer_invoice_item_close"
     data-kt-drawer-overlay="true"
     data-kt-drawer-width="{default:'500px', lg:'700px'}"
     wire:ignore.self>

    <div class="card rounded-0 w-100">
        <div class="card-header pe-5">
            <div class="card-title">
                <span class="fs-4 fw-bold" id="drawer_title">
                    {{ $editItemMode ? __('Edit Invoice Item') : __('Add Invoice Item') }}
                </span>
            </div>
            <div class="card-toolbar">
                <div class="btn btn-sm btn-icon btn-active-light-primary" id="kt_drawer_invoice_item_close">
                    <i class="ki-duotone ki-cross fs-2">
                        <span class="path1"></span>
                        <span class="path2"></span>
                    </i>
                </div>
            </div>
        </div>

        <div class="card-body hover-scroll-overlay-y">
            <div class="row">
                @if($currentItemIndex !== null)
                    <div class="col-12 col-lg-6 mb-5">
                        <label class="fs-6 fw-semibold form-label">
                            {{ __('Visit date') }}
                        </label>
                        <select class="form-select form-select-sm form-select-solid"
                                data-control="select2"
                                data-placeholder="{{__('Select an option')}}"
                                data-route="{{ route('visits-schedule.list') }}"
                                data-event-name="invoice.change.date"
                                data-event-name-unselect="invoice.change.date"
                                data-depends-on-select="#client_branch_select,#visits_mode"
                                data-depends-on-param="branch_id, visits_list_mode"
                                data-index="{{ $currentItemIndex }}"
                                wire:model="form.invoice_items.{{ $currentItemIndex }}.visit_date_id"
                                name="form.invoice_items[{{ $currentItemIndex }}][visit_date_id]"
                                data-hide-search="true">
                            <option value="{{ $form->invoice_items[$currentItemIndex]->getVisitDateId() }}"
                                    selected="selected">
                                {{ $form->invoice_items[$currentItemIndex]->getVisitDateId() ? $form->invoice_items[$currentItemIndex]->getDateTz() : __('Select an option') }}
                            </option>
                        </select>
                        @error("form.invoice_items.{$currentItemIndex}.visit_date_id")
                        <span class="text-danger">{{ __($message) }}</span>
                        @enderror
                    </div>

                    <div class="col-12 col-lg-6 mb-5">
                        <label class="fs-6 fw-semibold form-label">
                            {{__('Workers quantity')}}
                        </label>
                        <input type="text"
                               name="form.invoice_items[{{ $currentItemIndex }}][workers_qty]"
                               wire:model="form.invoice_items.{{ $currentItemIndex }}.workers_qty"
                               wire:change="calculateTotal"
                               class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                               placeholder="{{ __('Workers quantity') }}"
                        />
                        @error("form.invoice_items.{$currentItemIndex}.workers_qty")
                        <span class="text-danger">{{ __($message) }}</span>
                        @enderror
                    </div>

                    <div class="col-12 col-lg-6 mb-5">
                        <label class="fs-6 fw-semibold form-label">
                            {{__('Total work amount')}}
                        </label>
                        <input type="text"
                               name="form.invoice_items[{{ $currentItemIndex }}][total_work_amount]"
                               wire:model="form.invoice_items.{{ $currentItemIndex }}.total_work_amount"
                               wire:change="calculateTotal"
                               class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                               placeholder="{{ __('Total work amount') }}"
                        />
                        @error("form.invoice_items.{$currentItemIndex}.total_work_amount")
                        <span class="text-danger">{{ __($message) }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 col-12 mb-5">
                        <label class="fs-6 fw-semibold form-label">
                            {{__('Warehouse')}}
                        </label>
                        <input type="text"
                               name="form.invoice_items[{{ $currentItemIndex }}][warehouse]"
                               wire:model="form.invoice_items.{{ $currentItemIndex }}.warehouse"
                               wire:change="calculateTotal"
                               class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                               placeholder="{{ __('Warehouse') }}"
                        />
                        @error("form.invoice_items.{$currentItemIndex}.warehouse")
                        <span class="text-danger">{{ __($message) }}</span>
                        @enderror
                    </div>

                    <div class="row mb-4">
                        <div class="col-6">
                            <label class="fs-6 fw-semibold form-label">
                                {{__('Transportation')}}
                            </label>
                            <select class="form-select form-select-sm form-select-solid invoice_transportation_id_select"
                                    data-control="select2"
                                    data-route="{{ route('transportation.list') }}"
                                    data-event-name="invoice.change.transportation_id"
                                    data-event-name-unselect="invoice.change.transportation_id"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-index="{{ $currentItemIndex }}"
                                    name="form.invoice_items[{{ $currentItemIndex }}][transportation_id]"
                                    wire:model="form.invoice_items.{{ $currentItemIndex }}.transportation_id"
                                    data-hide-search="true">
                                <option value="{{ $form->invoice_items[$currentItemIndex]->getTransportationId() ?? '' }}"
                                        selected="selected">
                                    {{ $form->invoice_items[$currentItemIndex]->getTransportationLabel() ?? __('Select an option') }}
                                </option>
                            </select>
                            @error("form.invoice_items.{$currentItemIndex}.transportation_id")
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                        </div>
                        <div class="col-6">
                            <!--begin::Switch-->
                            <div class="form-check form-switch form-check-custom form-check-solid me-10 mb-2">
                                <input class="form-check-input h-20px w-30px" type="checkbox"
                                       name="form.invoice_items[{{ $currentItemIndex }}][discount_availability]"
                                       wire:change="calculateTotal"
                                       wire:model="form.invoice_items.{{ $currentItemIndex }}.discount_availability"
                                        {{ $form->invoice_items[$currentItemIndex]->getDiscountAvailability() == 1 ? 'checked' : '' }}
                                />
                                <label class="fs-6 fw-semibold form-check-label text-black">
                                    {{__('Transportation discount')}} (%)
                                </label>
                            </div>
                            <!--end::Switch-->
                            <!--begin::Label-->
                            @if ($form->invoice_items[$currentItemIndex]->getDiscountAvailability() == 1)
                                <input type="text"
                                       name="form.invoice_items[{{ $currentItemIndex }}][discount]"
                                       wire:model="form.invoice_items.{{ $currentItemIndex }}.discount"
                                       wire:change="calculateTotal"
                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                       placeholder="{{ __('Discount') }}"
                                />
                            @endif
                            <!--end::Label-->
                        </div>
                    </div>

                    <div class="alert alert-primary alert-light d-flex align-items-center justify-content-between px-2">
                        <div class="my-2">
                            <h5 class="m-0">
                                {{ __('Wage rates') }}
                            </h5>
                        </div>
                        <div class="actions-contrainer">
                            <button type="button" class="btn btn-sm btn-primary"
                                    wire:click="addWageRate({{ $currentItemIndex }})">
                                {{ __('Add') }}
                                <i class="fa fa-sm fa-plus ms-1"></i>
                            </button>
                        </div>
                    </div>

                    <div class="wage-rates-container border rounded mb-2">
                        @if($form->invoice_items[$currentItemIndex]->getWageRates()->isNotEmpty())
                            @foreach($form->invoice_items[$currentItemIndex]->getWageRates() as $wageRateIndex => $wageRate)
                                <div class="wage-rate-item mb-1">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="col-6 mb-2 me-2">
                                            @if ($wageRateIndex == 0)
                                                <label class="fs-6 fw-semibold form-label">{{ __('Wage rate') }}</label>
                                            @endif
                                            <select class="form-select form-select-sm form-select-solid wage-rate-select"
                                                    data-control="select2"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    data-route="{{ route('wage-rates.list') }}"
                                                    data-event-name="invoice.change.wage_rate"
                                                    wire:model="form.invoice_items.{{ $currentItemIndex }}.wage_rates.{{ $wageRateIndex }}.id"
                                                    data-index="{{ $wageRateIndex }}"
                                                    data-hide-search="true">
                                                <option value="{{ $wageRate['id'] }}" selected>
                                                    {{ $wageRate['amount'] }}
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-5 mb-2">
                                            @if ($wageRateIndex == 0)
                                                <label class="fs-6 fw-semibold form-label">{{ __('Hours') }}</label>
                                            @endif
                                            <div class="input-group input-group-sm">
                                                <input type="text"
                                                       wire:model="form.invoice_items.{{ $currentItemIndex }}.wage_rates.{{ $wageRateIndex }}.hours"
                                                       wire:change="calculateTotal"
                                                       class="form-control form-control-sm form-control-solid"
                                                       placeholder="{{ __('Working hours') }}"
                                                />
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-danger fs-8 py-1 px-2 ms-2 @if($wageRateIndex === 0) mt-8 @endif"
                                                wire:click="removeWageRate({{ $currentItemIndex }}, {{ $wageRateIndex }})">
                                            <span class="fa fa-trash"></span>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-light-primary d-flex align-items-center p-3">
                                <i class="fas fa-info-circle fs-3 me-3"></i>
                                <div class="d-flex flex-column">
                                    <span>{{ __('No wage rates added yet. Click "Add" button to add wage rates.') }}</span>
                                </div>
                            </div>
                        @endif
                    </div>

                    @error("form.invoice_items.{$currentItemIndex}.wage_rates")
                    <div class="text-danger mb-3">{{ __($message) }}</div>
                    @enderror
                @else
                    <div class="col-12">
                        <div class="alert alert-warning">
                            {{ __('No item selected') }}
                        </div>
                    </div>
                @endif
            </div>

            <div class="d-flex justify-content-end mt-5">
                <button type="button" class="btn btn-sm btn-primary" wire:click="saveInvoiceItem">
                    <span class="indicator-label" wire:loading.remove wire:target="saveInvoiceItem">
                        {{ __('Save') }}
                    </span>
                    <span class="indicator-progress" wire:loading wire:target="saveInvoiceItem">
                        {{ __('Please wait...') }}
                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
