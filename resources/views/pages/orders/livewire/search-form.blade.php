@php use App\Enums\OrderTypes;use App\Enums\RunTypes;use App\Livewire\Orders\SearchOrders; use App\Enums\BooleanEnum; use App\Enums\OrderStatuses; use App\Enums\OrderWorkStatusesExtended; @endphp

@php
    /**
     * @var int $orderType
     * @var SearchOrders $this
     */
@endphp
<div class="card shadow-sm mb-10" wire:ignore.self>
    <div class="card-body">
        <form id="search-form" action="#" wire:submit="search">
            @csrf
            <div class="row">
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="search_client_branch_select" class="fw-semibold fs-6 mb-2">
                            {{ __('Branch') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <select id='search_client_branch_select'
                                class="form-select form-select-sm form-select-solid search_client_branch_select"
                                data-control="select2"
                                data-route="{{ route('client.branches.list') }}"
                                data-event-name="order.search.change.client-branch"
                                data-event-name-unselect="order.search.change.client-branch"
                                data-placeholder="{{__('Select an option')}}"
                                name="client_branch_id"
                                wire:model="client_branch_id"
                                data-hide-search="true">
                            @if($this->getClientBranchId() !== null)
                                <option value="{{$this->getClientBranchId()}}" selected="selected">
                                    {{ $this->getBranchName() }}
                                </option>
                            @else
                                <option></option>
                            @endif
                        </select>
                        <!--end::Input-->
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="search_status_select" class="fw-semibold fs-6 mb-2">
                            {{ __('Status') }}
                        </label>
                        <select id='search_status_select'
                                class="form-select form-control-sm form-select-sm form-select-solid"
                                data-control="select2"
                                data-event-name="order.search.change.status"
                                data-event-name-unselect="order.search.change.status"
                                data-placeholder="{{__('Select an option')}}"
                                wire:model="status"
                                name="status"
                                data-hide-search="true">
                            <option></option>
                            @foreach(OrderStatuses::listData() as $status => $label)
                                @if($this->getStatus() === $status)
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
                    </div>
                </div>

                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="search_status_select" class="fw-semibold fs-6 mb-2">
                            {{ __('Work Status') }}
                        </label>
                        <select id='search_work_status_select'
                                class="form-select form-control-sm form-select-sm form-select-solid"
                                data-control="select2"
                                data-event-name="order.search.change.work-status"
                                data-event-name-unselect="order.search.change.work-status"
                                data-placeholder="{{__('Select an option')}}"
                                wire:model="work_status"
                                name="work_status"
                                data-hide-search="true">
                            <option></option>
                            @foreach(OrderWorkStatusesExtended::listData() as $status => $label)
                                @if($this->getWorkStatus() === $status)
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
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <!--begin::Label-->
                        <label for="orderNumber" class="fw-semibold fs-6 mb-2">
                            {{ __('Order number') }}
                        </label>
                        <!--end::Label-->
                        <!--begin::Input-->
                        <input type="text"
                               class="form-control form-control-sm form-control-solid"
                               id="orderNumber"
                               name="order_number"
                               wire:model="order_number"
                               value="{{$this->getOrderNumber()}}">
                        <!--end::Input-->
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="created_at_daterange" class="fw-semibold fs-6 mb-2">
                            {{__('Datum (Od - Do)')}}
                        </label>
                        <input id="created_at_daterange"
                               data-plugin="flatpickr"
                               data-control="daterange-picker"
                               data-saved-date-from="{{rangeDateFrom($this->getCreatedAtDateRange())}}"
                               data-saved-date-to="{{rangeDateTo($this->getCreatedAtDateRange())}}"
                               type="text"
                               class="form-control form-control-sm form-control-solid daterange-picker"
                               name="created_at_date_range"
                               wire:model="created_at_date_range"
                               value="{{$this->getCreatedAtDateRange()}}">
                    </div>
                </div>

                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="realization_daterange" class="fw-semibold fs-6 mb-2">
                            {{__('Datum Realizace (Od - Do)')}}
                        </label>
                        <input id="realization_daterange"
                               data-plugin="flatpickr"
                               data-control="daterange-picker"
                               data-saved-date-from="{{rangeDateFrom($this->getRealizationDateRange())}}"
                               data-saved-date-to="{{rangeDateTo($this->getRealizationDateRange())}}"
                               type="text"
                               class="form-control form-control-sm form-control-solid"
                               name="realization_date_range"
                               wire:model="realization_date_range"
                               value="{{$this->getRealizationDateRange()}}">
                    </div>
                </div>
                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="search_run_type_select" class="fw-semibold fs-6 mb-2">
                            {{__('RUN')}}
                        </label>
                        <select id='search_run_type_select'
                                class="form-select form-control-sm form-select-sm form-select-solid"
                                data-control="select2"
                                data-event-name="order.search.change.run"
                                data-event-name-unselect="order.search.change.run"
                                data-placeholder="{{__('Select an option')}}"
                                wire:model="run"
                                name="run"
                                data-hide-search="true">
                            <option></option>
                            @foreach(RunTypes::listData() as $status => $label)
                                @if($this->getRun() === $status)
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
                    </div>
                </div>

                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="has_file" class="fw-semibold fs-6 mb-2">
                            {{ __('Has Main File') }}
                        </label>
                        <select id="has_file"
                                data-control="select2"
                                data-placeholder="{{ __('Select an option') }}"
                                data-event-name="order.search.change.has-file"
                                data-event-name-unselect="order.search.change.file"
                                class="form-control form-select form-control-sm form-select-sm form-select-solid"
                                name="has_file"
                                wire:model="has_file"
                                data-hide-search="true">
                            <option></option>
                            @foreach(BooleanEnum::listData() as $value => $label)
                                <option value="{{ $value }}" {{ $this->has_file === $value ? 'selected' : '' }}>
                                    {{ __($label) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-3 mb-5">
                    <div class="form-group">
                        <label for="search_order_type_select" class="fw-semibold fs-6 mb-2">
                            {{__('Order Type')}}
                        </label>
                        <select id='search_order_type_select'
                                class="form-select form-control-sm form-select-sm form-select-solid"
                                data-control="select2"
                                data-event-name="order.search.change.order-type"
                                data-event-name-unselect="order.search.change.order-type"
                                data-placeholder="{{__('Select an option')}}"
                                wire:model="order_type"
                                name="order_type"
                                data-hide-search="true">
                            <option></option>
                            @foreach(OrderTypes::listData() as $status => $label)
                                @if($this->getOrderType() === $status)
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
                    </div>
                </div>

            </div>
            <div class="row mt-3">
                <div class="mx-auto">
                    <button type="submit" class="btn btn-sm btn-primary">
                            <span class="indicator-label" wire:loading.remove>
                                {{__('Search')}}
                            </span>
                        <span class="indicator-progress" wire:loading>
                                {{__('Please wait...')}}
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                    </button>
                    &nbsp;&nbsp;
                    <button class="btn btn-sm btn-secondary m-btn m-btn--icon" wire:click="resetForm">
                        <span>
                            <span>
                                {{ __('Reset') }}
                            </span>
                        </span>
                    </button>
                    &nbsp;&nbsp;
                    @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                        <button id="excel-export-button" type="button" wire:click="exportExcel"
                                class="btn btn-sm btn-success">
                            {{ __('Excel export') }}
                        </button>
                    @endif
                </div>
            </div>
        </form>
    </div>
</div>