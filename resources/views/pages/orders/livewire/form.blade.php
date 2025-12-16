@php use App\Enums\OrderStatuses; use App\Enums\OrderWorkStatuses;use App\Enums\OrderTypes; use App\Enums\OrderOptions; use App\Enums\OrderPolicy; use App\Enums\RunTypes;use App\Livewire\Forms\OrderForm;use App\Models\Clients;use App\Models\Files; use Illuminate\Support\Facades\Auth;  @endphp
@php
    /**
     * @var Clients $client
     * @var Files $file
     * @var OrderForm $form
     */
@endphp

<div wire:ignore.self>
    <div class="row mb-10">
        <div class="col-lg-12">
            <div class="files-form-wrapper pb-3">
                <div class="tabs">
                    <ul id="orderTabsNav" class="nav nav-tabs tabs-custom tabs-effect-scale tabs-theme-1">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_main_1">
                                <i class="icon-book"></i>{{ __('Form') }}
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_main_2">
                                <i class="icon-list-alt"></i>{{ __('Activities') }}
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" id="mainTabContent">
                    <div class="tab-pane fade show active" id="kt_tab_pane_main_1" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="card">
                                    <!--begin::Form-->
                                    <form id="{{$action}}_client_form" class="card-body px-2" action="#" wire:submit="save">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{ __('Order Number') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" wire:model="form.order_number" name="order_number"
                                                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                           placeholder="{{ __('Order Number') }}"/>
                                                    <!--end::Input-->
                                                    @error('form.order_number')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>
                                            <div class="col-lg-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label for="order_type_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Order Type')}}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='order_type_select'
                                                            class="form-select form-select-sm form-select-solid"
                                                            data-control="select2"
                                                            data-placeholder="{{ __('Select an option') }}"
                                                            wire:model="form.type"
                                                            data-event-name="order.change.type"
                                                            name="form.type"
                                                            data-hide-search="true">
                                                        @foreach(OrderTypes::listData() as $type => $label)
                                                            <option></option>
                                                            @if($form->getType() === $type)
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
                                                    @error('form.type')
                                                        <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>
                                        </div>
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3">
                                            <!--begin::Label-->
                                            <label for="client_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{__('Client')}}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select id='client_select'
                                                    class="form-select form-select-sm form-select-solid"
                                                    data-control="select2"
                                                    data-route="{{ route('clients.list') }}"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    data-event-name="order.change.client_id"
                                                    wire:model="form.client_id"
                                                    name="form.client_id"
                                                    data-hide-search="true">
                                                <option></option>
                                                @if($form->getClientId() !== null)
                                                    <option value="{{ $form->getClientId() }}" selected="selected">
                                                        {{ $form->getClientName() }}
                                                    </option>
                                                @endif
                                            </select>
                                            <!--end::Input-->
                                            @error('form.client_id')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 @if($form->getClientId() === null) d-none @endif">
                                            <!--begin::Label-->
                                            <label for="client_branch_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{__('Branch')}}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select id='client_branch_select'
                                                    class="form-select form-select-sm form-select-solid"
                                                    data-control="select2"
                                                    data-route="{{ route('client.branches.list') }}"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    data-event-name="order.change.client_branch_id"
                                                    data-event-name-unselect="order.change.client_branch_id"
                                                    data-depends-on-select="#client_select"
                                                    data-depends-on-param="client_id"
                                                    wire:model="form.client_branch_id"
                                                    name="form.client_branch_id"
                                                    data-hide-search="true">
                                                <option value="{{$form->getClientBranchId()}}" selected="selected">
                                                    {{ $form->getBranchName() }}
                                                </option>
                                            </select>
                                            <!--end::Input-->
                                            @error('form.client_branch_id')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3 @if(($form->getType() === OrderTypes::CUMULATIVE && $form->getClientBranchId() !== null) === false) d-none @endif">
                                            <!--begin::Label-->
                                            <label for="visit_schedule_date_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                {{__('Visit date')}}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <select class="form-select form-select-sm form-select-solid select2-hidden-accessible"
                                                    data-control="select2"
                                                    data-placeholder="{{__('Select an option')}}"
                                                    data-route="{{ route('visits-schedule.list') }}"
                                                    data-event-name="order.change.visits"
                                                    data-event-name-unselect="order.unselect.visits"
                                                    data-depends-on-select="#client_branch_select, #order_type_select"
                                                    data-depends-on-param="branch_id, order_type"
                                                    name="form.visits_id"
                                                    multiple="multiple"
                                                    data-hide-search="true">
                                                @foreach($form->getVisitsId() ?? [] as $visit)
                                                    <option value="{{ Arr::get($visit, 'id') }}" selected>
                                                        {{ Arr::get($visit, 'text') }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <!--end::Input-->
                                            @error('form.visits_id')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->
                                        <div class="fv-row mb-3" id="until_date_datepicker">
                                            <!--begin::Label-->
                                            <label for="until_date_datepicker" class="fw-semibold fs-7 mb-1 text-nowrap required">
                                                {{ __('Date Until') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input class="form-control form-control-sm form-control-solid"
                                                   placeholder="{{ __('Pick a date') }}"
                                                   data-plugin="flatpickr"
                                                   data-control="datepicker"
                                                   id="until_date_datepicker"
                                                   data-saved-date="{{ $form->getUntilDate() }}"
                                                   data-event-name="order.change.until_date"
                                                   wire:model="form.until_date"
                                                   name="until_date"
                                                   value="{{ $form->getUntilDate() }}"/>
                                            <!--end::Input-->
                                            @error('form.until_date')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->
                                        <div class="row">
                                            <div class="col-sm-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{ __('HMG/EXT') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='option_select'
                                                            class="form-select form-select-sm form-select-solid"
                                                            data-control="select2"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            data-event-name="order.change.hmg"
                                                            wire:model="form.hmg"
                                                            name="form.hmg"
                                                            data-hide-search="true">
                                                        <option></option>
                                                        @foreach(OrderOptions::listData() as $status => $label)
                                                            @if($form->getStatus()===$status)
                                                                <option value="{{ $status }}" selected>
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @else
                                                                <option value="{{ $status }}">
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.hmg')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{ __('RUN') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->

                                                    <select id='run_type_select'
                                                            class="form-select form-select-sm form-select-solid"
                                                            data-control="select2"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            data-event-name="order.change.run_type"
                                                            wire:model="form.run"
                                                            name="form.run"
                                                            data-hide-search="true">
                                                        <option></option>
                                                        @foreach(RunTypes::listData() as $status => $label)
                                                            @if($form->getRun() === $status)
                                                                <option value="{{ $status }}" selected>
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @else
                                                                <option value="{{ $status }}">
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.run')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                        <!--begin::Input group-->
                                        <div class="fv-row mb-3">
                                            <!--begin::Label-->
                                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Order note') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <input type="text" wire:model="form.note" name="note"
                                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                   placeholder="{{ __('Order note') }}"/>
                                            <!--end::Input-->
                                            @error('form.note')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <!--end::Input group-->
                                        <div class="fv-row mb-3">
                                            <!--begin::Label-->
                                            <label for="delayedFaultCheckbox" class="fw-semibold fs-7 mb-1 text-nowrap">
                                                {{ __('Delayed fault') }}
                                            </label>
                                            <!--end::Label-->
                                            <!--begin::Input-->
                                            <div class="form-check form-check-custom form-check-solid">
                                                <input class="form-check-input" type="checkbox" name="delayed_fault"
                                                       wire:model="form.delayed_fault" id="delayedFaultCheckbox">
                                            </div>
                                            <!--end::Input-->
                                            @error('form.delayed_fault')
                                            <span class="text-danger">{{ __($message) }}</span>
                                            @enderror
                                        </div>


                                        @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']) && !Auth::user()->hasRole('employee'))
                                            <div class="row">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3 col-sm-6">
                                                    <!--begin::Label-->
                                                    <label for="status_select" class="fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Status')}}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='status_select'
                                                            class="form-select form-select-sm form-select-solid"
                                                            data-control="select2"
                                                            data-placeholder="{{__('Select a status')}}"
                                                            wire:model="form.status"
                                                            data-event-name="order.change.status"
                                                            name="form.status"
                                                            data-hide-search="true">
                                                        <option></option>
                                                        @foreach(OrderStatuses::listData() as $status => $label)
                                                            @if($form->getStatus()===$status)
                                                                <option value="{{ $status }}" selected>
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @else
                                                                <option value="{{ $status }}">
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.status')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->

                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3 col-sm-6">
                                                    <!--begin::Label-->
                                                    <label for="work_status_select" class="fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Work Status')}}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='work_status_select'
                                                            class="form-select form-select-sm form-select-solid"
                                                            data-control="select2"
                                                            data-placeholder="{{__('Select a status')}}"
                                                            wire:model="form.work_status"
                                                            data-event-name="order.change.work_status"
                                                            data-event-name-unselect="order.change.work_status"
                                                            name="form.work_status"
                                                            data-hide-search="true">
                                                        <option></option>
                                                        @foreach(OrderWorkStatuses::listData() as $work_status => $label)
                                                            @if($form->getWorkStatus()===$work_status)
                                                                <option value="{{ $work_status }}" selected>
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @else
                                                                <option value="{{ $work_status }}">
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.status')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Realization') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input id="realization_datepicker"
                                                       wire:model="form.realization"
                                                       name="realization"
                                                       data-plugin="flatpickr"
                                                       data-control="datepicker"
                                                       data-saved-date="{{ $form->getRealization() }}"
                                                       data-event-name="order.change.realization"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Realization') }}"/>
                                                <!--end::Input-->
                                                @error('form.realization')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <!--begin::Input group-->
                                                    <div class="fv-row mb-3">
                                                        <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                            {{ __('DPH/PDP') }}
                                                        </label>
                                                        <select id='order_dph'
                                                                class="form-select form-select-sm form-select-solid"
                                                                data-control="select2"
                                                                data-event-name="order.change.dph"
                                                                data-placeholder="{{ __('Select an option') }}"
                                                                wire:model="form.dph"
                                                                name="form.dph"
                                                                data-hide-search="true">
                                                            <option></option>
                                                            @foreach(OrderPolicy::listData() as $status => $label)
                                                                @if($form->getDph()===$status)
                                                                    <option value="{{ $status }}" selected>
                                                                        {{ __($label)  }}
                                                                    </option>
                                                                @else
                                                                    <option value="{{ $status }}">
                                                                        {{ __($label)  }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        </select>

                                                        @error('form.dph')
                                                        <span class="text-danger">{{ __($message) }}</span>
                                                        @enderror
                                                    </div>
                                                    <!--end::Input group-->
                                                </div>
                                                <div class="col-lg-6">
                                                    <!--begin::Input group-->
                                                    <div class="fv-row mb-3">
                                                        <!--begin::Label-->
                                                        <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                            {{ __('Order') }}
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input type="text" wire:model="form.row_order" name="row_order"
                                                               class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                               placeholder="{{ __('Order') }}"/>
                                                        <!--end::Input-->
                                                        @error('form.row_order')
                                                        <span class="text-danger">{{ __($message) }}</span>
                                                        @enderror
                                                    </div>
                                                    <!--end::Input group-->
                                                </div>
                                            </div>
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Materials') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <select class="form-select form-select-sm form-select-solid"
                                                        data-control="select2"
                                                        data-route="{{ route('materials.list') }}"
                                                        data-event-name="order.select.materials"
                                                        data-event-name-unselect="order.unselect.materials"
                                                        data-placeholder="{{__('Select an option')}}"
                                                        name="form.materials_id"
                                                        multiple="multiple"
                                                        data-hide-search="true">
                                                    @foreach($form->getMaterialsId() ?? [] as $material)
                                                        <option value="{{ Arr::get($material, 'id') }}" selected>
                                                            {{ Arr::get($material, 'text') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <!--end::Input-->
                                                @error('form.materials_id')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Client notification mail') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.client_notification_mail"
                                                       name="client_notification_mail"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Client notification mail') }}"/>
                                                <!--end::Input-->
                                                @error('form.client_notification_mail')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Invoice Number') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.invoice_number" name="invoice_number"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Invoice Number') }}"/>
                                                <!--end::Input-->
                                                @error('form.invoice_number')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Invoice Date') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.invoice_date" name="invoice_date"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Invoice Date') }}"/>
                                                <!--end::Input-->
                                                @error('form.invoice_date')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Workers Quantity') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.workers_quantity" name="workers_quantity"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Workers Quantity') }}"/>
                                                <!--end::Input-->
                                                @error('form.workers_quantity')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Working Hours') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.working_hours" name="working_hours"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Working Hours') }}"/>
                                                <!--end::Input-->
                                                @error('form.workers_hours')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Start of work') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input id="work_start_time_picker"
                                                       wire:model="form.work_start_time"
                                                       name="work_start_time"
                                                       data-plugin="flatpickr"
                                                       data-control="datetime-picker"
                                                       data-saved-date="{{ $form->getWorkStartTime() }}"
                                                       data-event-name="order.change.work_start_time"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Start of work') }}"/>
                                                <!--end::Input-->
                                                @error('form.work_start_time')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->

                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('End of work') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input id="work_end_time_picker"
                                                       wire:model="form.work_end_time"
                                                       name="work_end_time"
                                                       data-plugin="flatpickr"
                                                       data-control="datetime-picker"
                                                       data-saved-date="{{ $form->getWorkEndTime() }}"
                                                       data-event-name="order.change.work_end_time"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('End of work') }}"/>
                                                <!--end::Input-->
                                                @error('form.work_end_time')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Price per Hour') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.price_per_hour" name="price_per_hour"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Price per Hour') }}"/>
                                                <!--end::Input-->
                                                @error('form.price_per_hour')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Warehouse') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.warehouse" name="warehouse"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Warehouse') }}"/>
                                                <!--end::Input-->
                                                @error('form.warehouse')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                            <!--begin::Input group-->
                                            <div class="fv-row mb-3">
                                                <!--begin::Label-->
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Delivery') }}
                                                </label>
                                                <!--end::Label-->
                                                <!--begin::Input-->
                                                <input type="text" wire:model="form.delivery" name="delivery"
                                                       class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                       placeholder="{{ __('Delivery') }}"/>
                                                <!--end::Input-->
                                                @error('form.delivery')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                            <!--end::Input group-->
                                        @endif
                                        <!--begin::Actions-->
                                        <div class="text-end pt-5">
                                            <a href="{{ route('orders.index') }}"
                                               class="btn btn-sm btn-light me-3"
                                               wire:loading.attr="disabled">
                                                {{__('Back')}}
                                            </a>
                                            <button type="submit" class="btn btn-sm btn-primary"
                                                    wire:loading.attr="disabled">
                                                <span class="indicator-label" wire:loading.remove wire:target="save">
                                                    {{__('Submit')}}
                                                </span>
                                                <span class="indicator-progress" wire:loading wire:target="save">
                                                    {{__('Please wait...')}}
                                                    <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                                </span>
                                            </button>
                                        </div>
                                        <!--end::Actions-->
                                    </form>
                                    <!--end::Form-->
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-body" id="order-file-block-ui-target">
                                        <div class="files-form-wrapper pb-3">
                                            <ul id="filesTabsNav" class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                                                <li class="nav-item">
                                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_1">
                                                        {{ __('Main file') }}
                                                    </button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_2">
                                                        {{ __('Cancel file') }}
                                                    </button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_3">
                                                        {{ __('Attachments') }}
                                                    </button>
                                                </li>
                                                <li class="nav-item">
                                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_4">
                                                        {{ __('Reports') }}
                                                    </button>
                                                </li>
                                            </ul>
                                            @if ($form->errorMessage)
                                                <div class="mt-10 alert alert-danger">
                                                    <p class="m-0">{{__($form->errorMessage)}}</p>
                                                </div>
                                            @endif
                                            <div class="tab-content" id="myTabContent">
                                                <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                                                    @include('pages.orders.livewire._partials.main-flie-dz-area')
                                                </div>
                                                <div class="tab-pane fade show" id="kt_tab_pane_2" role="tabpanel">
                                                    @include('pages.orders.livewire._partials.cancel-file-dz-area')
                                                </div>
                                                <div class="tab-pane fade show" id="kt_tab_pane_3" role="tabpanel">
                                                    @include('pages.orders.livewire._partials.attachments-dz-area')
                                                </div>
                                                <div class="tab-pane fade show" id="kt_tab_pane_4" role="tabpanel">
                                                    @include('pages.orders.livewire._partials.reports-dz-area')
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_main_2" role="tabpanel">
                        <livewire:audit-logs :logs="$logs"></livewire:audit-logs>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function initActiveTab() {
            var tabIdFromUrl = window.location.hash;
            if (tabIdFromUrl) {
                var activeTabBtn = $('[data-bs-target="' + tabIdFromUrl + '"]');
                if (activeTabBtn) {
                    var tab = new bootstrap.Tab(activeTabBtn);
                    tab.show();
                }
            }
        }

        $(document).ready(function ($) {
            $(document).on('click', '[data-bs-toggle="tab"]', function (event) {
                var activeTabId = $(this).attr('data-bs-target');
                history.pushState(null, null, activeTabId);
            });
        });

        document.addEventListener('livewire:initialized', function () {
            initActiveTab();
            Livewire.hook('morph.updated', ({el, component}) => {
                if (el.id === 'kt_tab_pane_4' || el.id === 'kt_tab_pane_main_3') {
                    initActiveTab();
                }
            });
        });
    </script>
@endpush