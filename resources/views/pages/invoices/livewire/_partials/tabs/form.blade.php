@php use App\Enums\Months;use App\Enums\OrderOptions;use App\Enums\OrderPolicy;use App\Enums\VisitsListModes;use App\Livewire\Forms\InvoicesForm; @endphp
@php
    /**
     * @var InvoicesForm $form
     */
@endphp
<div class="card bordless-card">
    <div class="card-body px-2">
        <div class="row">
            <div class="col-lg-6">
                <div class="fv-row mb-3">
                    <!--begin::Label-->
                    <label for="client_branch_select"
                           class="required fw-semibold fs-7 mb-1 text-nowrap col-4">
                        {{__('Branch')}}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select id='client_branch_select'
                            class="form-select form-select-sm form-select-solid col-2 col-8 @if($form->getLocked()) disabled-item @endif"
                            data-control="select2"
                            data-route="{{ route('client.branches.list') }}"
                            data-placeholder="{{__('Select an option')}}"
                            data-event-name="invoice.change.client_branch_id"
                            data-event-name-unselect="invoice.change.client_branch_id"
                            wire:model="form.client_branch_id"
                            name="form.client_branch_id"
                            data-hide-search="true">
                        <option value="{{$form->getClientBranchId()}}" selected="selected">
                            {{ $form->getBranchName() }}
                        </option>
                    </select>
                    <!--end::Input-->
                    @error('form.client_branch_id')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                    <input id="visits_mode" type="hidden" name="visits_list_mode" value="{{ VisitsListModes::ALL }}"/>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-3">
                    <!--begin::Label-->
                    <label for="invoice_orders_select"
                           class="required fw-semibold fs-7 mb-1 text-nowrap col-4">
                        {{__('Orders')}}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select id='invoice_orders_select'
                            class="form-select form-select-sm form-select-solid @if($form->getLocked()) disabled-item @endif"
                            data-control="select2"
                            data-placeholder="{{__('Select an option')}}"
                            data-route="{{ route('orders.list') }}"
                            data-event-name="invoice.select.orders"
                            data-event-name-unselect="invoice.unselect.orders"
                            data-depends-on-select="#client_branch_select"
                            data-depends-on-param="branch_id"
                            name="form.orders_id"
                            multiple="multiple"
                            data-hide-search="true">
                        @foreach($form->getOrdersId() ?? [] as $order)
                            <option value="{{ Arr::get($order, 'id') }}" selected>
                                {{ Arr::get($order, 'text') }}
                            </option>
                        @endforeach
                    </select>
                    <!--end::Input-->
                    @error('form.orders_id')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-3">
                    <!--begin::Label-->
                    <label for="invoice_orders_select"
                           class="required fw-semibold fs-7 mb-1 text-nowrap col-4">
                        {{__('Settlement period')}}:
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <div class="input-group input-group-solid flex-nowrap" data-select2-id="select2-data-82-0x56">
                        <select id='accounting_period_month_select'
                                class="form-select form-select-sm form-select-solid col-12 @if($form->getLocked()) disabled-item @endif me-2"
                                data-control="select2"
                                data-placeholder="{{__('Month')}}"
                                data-event-name="invoice.change.accounting_month"
                                wire:model="form.accounting_month"
                                name="form.accounting_month"
                                data-hide-search="true">
                            @foreach(Months::listData() as $month => $label)
                                <option></option>
                                @php
                                    $mounthInNumbers = Months::toNumber($month);
                                @endphp
                                <option value="{{ $mounthInNumbers }}" {{ $form->getAccountingMonth() == $mounthInNumbers ? 'selected' : '' }}>
                                    {{ __($label) }}
                                </option>
                            @endforeach
                        </select>
                        <!--end::Input-->
                        @error('form.accounting_month')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <span>&nbsp;&nbsp;</span>
                        <select id='accounting_period_year_select'
                                class="form-select form-select-sm form-select-solid col-8 @if($form->getLocked()) disabled-item @endif"
                                data-control="select2"
                                data-placeholder="{{__('Year')}}"
                                data-event-name="invoice.change.accounting_year"
                                name="form.accounting_year"
                                wire:model="form.accounting_year"
                                data-hide-search="true">
                            @foreach(range(2025, 2035) as $year)
                                <option></option>
                                <option value="{{ $year }}" {{$form->getAccountingYear() == $year ? 'selected' : ''}}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                        <!--end::Input-->
                        @error('form.accounting_year')
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-3">
                    <!--begin::Label-->
                    <label for="invoice_tax_mode_select"
                           class="fw-semibold fs-7 mb-1 text-nowrap col-4">
                        {{__('Tax mode')}}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <select id='invoice_tax_mode_select'
                            class="form-select form-select-sm form-select-solid col-8 @if($form->getLocked()) disabled-item @endif"
                            data-control="select2"
                            data-placeholder="{{__('Select an option')}}"
                            data-event-name="invoice.change.tax_mode"
                            name="form.tax_mode"
                            wire:model="form.tax_mode"
                            data-hide-search="true">
                        @foreach(OrderPolicy::listData() as $type => $label)
                            <option></option>
                            @if($form->getTaxMode() === $type)
                                <option value="{{ $type }}" selected>
                                    {{ __($label)  }}
                                </option>
                            @else
                                <option value="{{ $type }}">
                                    {{ __($label)  }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <!--end::Input-->
                    @error('form.tax_mode')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-3">
                    <!--begin::Label-->
                    <label for="invoice_scheduling_type_select"
                           class="fw-semibold fs-7 mb-1 text-nowrap col-4">
                        {{__('Scheduling mode')}}
                    </label>
                    <!--end::Label-->
                    <select id='invoice_scheduling_type_select'
                            class="form-select form-select-sm form-select-solid col-8 @if($form->getLocked()) disabled-item @endif"
                            data-control="select2"
                            data-placeholder="{{__('Select an option')}}"
                            data-event-name="invoice.change.scheduling_type"
                            name="form.scheduling_type"
                            wire:model="form.scheduling_type"
                            data-hide-search="true">
                        @foreach(OrderOptions::listData() as $option => $label)
                            <option></option>
                            @if($form->getSchedulingType() === $option)
                                <option value="{{ $option }}" selected>
                                    {{ __($label)  }}
                                </option>
                            @else
                                <option value="{{ $option }}">
                                    {{ __($label)  }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                    <!--end::Input-->
                    @error('form.tax_mode')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <!--end::Input group-->
                <!--begin::Input group-->
                <div class="fv-row mb-3">
                    <!--begin::Label-->
                    <label for="invoice_ordering_select" class="fw-semibold fs-7 mb-1 text-nowrap col-4">
                        {{__('Ordering')}}
                    </label>
                    <!--end::Label-->
                    <!--begin::Input-->
                    <input type="number" wire:model="form.ordering"
                           name="form.ordering"
                           class="form-control form-control-sm form-control-solid"
                           placeholder="{{__('Ordering')}}">
                    <!--end::Input-->
                    @error('form.ordering')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <!--end::Input group-->
            </div>
        </div>
    </div>
</div>