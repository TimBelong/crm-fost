@php
    use App\Models\Employees;use App\Models\Orders;
    use App\Models\VisitsSchedule;
    use App\Enums\VisitTypes;
    use Illuminate\Support\Facades\Auth;

    /**
     *   @var Orders $order;
     *   @var VisitsSchedule[] $visits;
     */
@endphp

<div>
    <div class="row justify-content-center mb-10">
        <div class="col-10">
            <div class="row align-items-center border-bottom border-1 border-primary pb-0">
                <div class="col-4 text-center">
                    <button wire:click="previousDay" class="btn btn-link">
                        <i class="bi bi-arrow-left-square" style="font-size: 1.2em"></i>
                    </button>
                </div>
                <div class="col-4 text-center fs-3 fw-bold text-gray-900 alignt">
                    {{ Carbon\Carbon::parse($today)->format('d.m.Y') }}
                </div>
                <div class="col-4 text-center">
                    <button wire:click="nextDay" class="btn btn-link">
                        <i class="bi bi-arrow-right-square" style="font-size: 1.2em"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card shadow-sm mb-10 red" wire:ignore.self>
        <div class="card-body pb-0 pt-5">
            <div class="mb-3">
                <form id="search-form" wire:submit="search">
                    <div class="row justify-content-start align-items-center">
                        <div class="col-12 col-md-3 col-xl-2 mb-5">
                            <div class="form-group">
                                <label for="visit_type_select" class="fw-semibold fs-6 mb-2">
                                    {{ __('Visit type') }}
                                </label>
                                <select id="visit_type_select"
                                        class="form-select form-control-sm form-select-sm form-select-solid"
                                        data-control="select2"
                                        data-event-name="visit.search.change.visit-type"
                                        wire:model="visit_type"
                                        name="visit_type">
                                    <option value="{{ VisitTypes::ALL }}">{{ __('All') }}</option>
                                    @foreach(VisitTypes::selectListData() as $type => $label)
                                        <option value="{{ $type }}">
                                            {{ __($label) }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('visit_type')
                                <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                            <div class="col-12 col-md-3 col-xl-2 mb-5">
                                <div class="form-group">
                                    <label for="invoice_select" class="fw-semibold fs-6 mb-2">
                                        {{ __('Has invoices') }}
                                    </label>
                                    <select id="invoice_select"
                                            class="form-select form-control-sm form-select-sm form-select-solid"
                                            data-control="select2"
                                            data-placeholder="{{__('Select an option')}}"
                                            data-event-name="visit.search.change.invoices"
                                            wire:model="has_invoice"
                                            name="has_invoice">
                                        <option></option>
                                        <option value="1">{{__('Yes')}}</option>
                                        <option value="0">{{__('No')}}</option>
                                    </select>
                                    @error('visit_type')
                                    <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="col-12 col-md-3 col-xl-2 mb-5">
                                <div class="form-group">
                                    <label for="printed_invoices_select" class="fw-semibold fs-6 mb-2">
                                        {{ __('Has printed invoices') }}
                                    </label>
                                    <select id="printed_invoices_select"
                                            class="form-select form-control-sm form-select-sm form-select-solid"
                                            data-control="select2"
                                            data-placeholder="{{__('Select an option')}}"
                                            data-event-name="visit.search.change.invoice-printed"
                                            wire:model="invoice_printed"
                                            name="invoice_printed">
                                        <option></option>
                                        <option value="1">{{__('Yes')}}</option>
                                        <option value="0">{{__('No')}}</option>
                                    </select>
                                    @error('visit_type')
                                    <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        @endif
                        <div class="col-8 col-md-6 col-xl-3">
                            <div class="row mt-3" style="align-items: flex-end">
                                <div class="mx-auto">
                                    <button type="submit" class="btn btn-sm btn-primary btn_submit">
                                        <span class="indicator-label" wire:loading.remove>
                                            {{__('Search')}}
                                        </span>
                                        <span class="indicator-progress" wire:loading>
                                            {{__('Please wait...')}}
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                        </span>
                                    </button>
                                    &nbsp;&nbsp;
                                    <button type="button" class="btn btn-sm btn-secondary m-btn m-btn--icon"
                                            wire:click="resetForm">
                                        <span>
                                            {{ __('Reset') }}
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @if(count($visits) > 0)
        <div class="row">
            @foreach ($visits as $visit)
                <div class="col-lg-6 col-md-6 col-xl-4 col-xxl-3 pb-5 d-flex align-items-stretch">
                    <div class="card w-100">
                        <div class="card-body">
                            <table class="table gy-1 gs-2">
                                <tr>
                                    <th>
                                        <div class="fw-semibold text-gray-500">
                                            {{ __('Branch') }}:
                                        </div>
                                    </th>
                                    <td>
                                        <div class="symbol-group symbol-hover ms-0 me-2">
                                            <span class="me-2 text-nowrap">
                                                {{ $visit->clientBranch->getNumber() . ' | ' . $visit->clientBranch->client?->getName() }}
                                            </span>
                                            @if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                                                <a class="btn btn-sm btn-light-primary px-2 py-1 text-center"
                                                   href="{{ route('client.branches.update', $visit->clientBranch) }}">
                                                    <span class="bi bi-pencil-fill fs-8"></span>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                    @if($visit->hasBranch() && !empty($visit->clientBranch->getLatitude()) && !empty($visit->clientBranch->getLongitude()))
                                        <th>
                                            <div class="fw-semibold text-gray-500">
                                                <i class="fa-solid fa-location-dot text-danger fs-2"></i>
                                            </div>
                                        </th>
                                    @endif
                                </tr>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-gray-500">
                                            {{ __('Address') }}:&nbsp;
                                        </div>
                                    </td>
                                    <td>
                                        <div class="symbol-group symbol-hover ms-0 me-2 mb-2 text-nowrap">
                                            {{ $visit->clientBranch->getCity() . ' | ' .$visit->clientBranch->getAddress() }}
                                        </div>
                                    </td>
                                    <td></td>
                                </tr>
                                @if($visit->employee instanceof Employees)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-gray-500 text-nowrap">
                                                {{ __('Supervisor') }}:&nbsp;
                                            </div>
                                        </td>
                                        <td>
                                            <div class="symbol-group symbol-hover ms-0 me-2 mb-2">
                                                {{ $visit->employee->getId() }} | {{$visit->employee->getFullName() }}
                                            </div>
                                        </td>
                                        <td></td>
                                    </tr>
                                @endif
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-gray-500 text-nowrap">
                                            {{ __('Visit type') }}:&nbsp;
                                        </div>
                                    </td>
                                    <td>
                                        <div class="symbol-group symbol-hover ms-0 me-2 mb-2">
                                            {{ VisitTypes::getLabel($visit->getType()) }}
                                        </div>
                                    </td>
                                    <td></td>
                                </tr>
                            </table>

                            @if(Auth::user()->hasRole('administrator') || $visit->getManagerApproved())
                                <div class="row mb-4">
                                    <div class="col-6">
                                        <div class="fs-6 text-gray-800 fw-bold border border-gray-300 border-dashed rounded py-3 px-4">
                                            <div class="">
                                                {{$visit->getWorkStartDatetime()?->tz(config('app.timezone_display'))?->format('d.m.Y H:i') ?? '-'}}
                                            </div>
                                            <div class="fw-semibold text-gray-500">{{ __('Start of work') }}</div>
                                        </div>

                                    </div>
                                    <div class="col-6">
                                        <div class="fs-6 text-gray-800 fw-bold border border-gray-300 border-dashed rounded py-3 px-4">
                                            <div>
                                                {{$visit->getWorkEndDatetime()?->tz(config('app.timezone_display'))?->format('d.m.Y H:i') ?? '-'}}
                                            </div>
                                            <div class="fw-semibold text-gray-500">{{ __('End of work') }}</div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="h-4px w-100 bg-light mb-5">
                                <div class="bg-primary rounded h-4px"></div>
                            </div>

                            <div class="symbol-group symbol-hover ms-0 me-2">
                                <div class="fw-semibold text-gray-500">
                                    {{ __('Orders') }}:&nbsp;
                                </div>
                                @foreach ($visit->activeOrdersWithParent() as $order)
                                    <a href="{{ route('orders.show', ['order' => $order->getId()]) }}"
                                       class="menu-link fs-.7"
                                       data-client-id="{{ $order->getId() }}">
                                        {{ $order->getOrderNumber() }}
                                    </a>@if (!$loop->last)
                                        ,&nbsp;
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        {{--                        <div class="card-footer">--}}
                        {{--                            <div class="row">--}}
                        {{--                                <div class="col-lg-6 mb-2">--}}
                        {{--                                    <div class="d-flex justify-content-center">--}}
                        {{--                                        <div class="col-2">--}}
                        {{--                                            <div class="form-check">--}}
                        {{--                                                <input--}}
                        {{--                                                        class="form-check-input approve-checkbox"--}}
                        {{--                                                        type="checkbox"--}}
                        {{--                                                        value="manager"--}}
                        {{--                                                        @if($visit->getManagerApproved()) checked @endif--}}
                        {{--                                                        disabled--}}
                        {{--                                                        id="manager-approved-check-{{ $visit->getId() }}"/>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}
                        {{--                                        <div class="col-10">--}}
                        {{--                                            <h3 class="fw-semibold fs-7 ms-1 text-nowrap">--}}
                        {{--                                                <label for="manager-approved-check-{{ $visit->getId() }}">--}}
                        {{--                                                    {{__('Manager approved')}}--}}
                        {{--                                                </label>--}}
                        {{--                                            </h3>--}}
                        {{--                                        </div>--}}
                        {{--                                    </div>--}}
                        {{--                                </div>--}}
                        {{--                                @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']) || $visit->getManagerApproved())--}}
                        {{--                                    <div class="col-lg-6 mb-2">--}}
                        {{--                                        <div class="d-flex justify-content-center">--}}
                        {{--                                            <div class="col-2">--}}
                        {{--                                                <div class="form-check">--}}
                        {{--                                                    <input class="form-check-input approve-checkbox"--}}
                        {{--                                                           @if($visit->getClientApproved()) checked @endif--}}
                        {{--                                                           type="checkbox" value="admin"--}}
                        {{--                                                           disabled--}}
                        {{--                                                           id="client-approved-check-{{ $visit->getId() }}"/>--}}
                        {{--                                                </div>--}}
                        {{--                                            </div>--}}
                        {{--                                            <div class="col-10">--}}
                        {{--                                                <h3 class="fw-semibold fs-7 ms-1 text-nowrap">--}}
                        {{--                                                    <label for="client-approved-check-{{ $visit->getId() }}}}">--}}
                        {{--                                                        {{__('Client approved')}}--}}
                        {{--                                                    </label>--}}
                        {{--                                                </h3>--}}
                        {{--                                            </div>--}}
                        {{--                                        </div>--}}
                        {{--                                    </div>--}}
                        {{--                                @endif--}}
                        {{--                            </div>--}}
                        {{--                        </div>--}}
                        <div class="card-footer">
                            <a href="{{ route('visits-schedule.show', ['visitId' => $visit->id]) }}"
                               class="btn btn-primary btn-sm mb-2 px-2 py-1">{{ __('Details') }}
                            </a>
                            @if ($visit->hasInvoice() && Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                                <a href="{{ route('invoices.update', ['invoice' => $visit->invoice]) }}"
                                   class="btn btn-warning btn-sm mb-2 px-2 py-1">{{ __('Invoice') }}
                                </a>
                            @endif
                            @if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                                <button class="btn btn-primary btn-sm mb-2 px-2 py-1"
                                        data-visit-id="{{ $visit->getId() }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#kt_modal_extend_visit">
                                    {{__('Next visit')}}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center px-5 pt-5 pt-lg-10 px-lg-10">
            <img src="{{ asset('assets/media/product/7.png') }}" class="w-100px d-block mx-auto mt-10">
            <p class="mt-10">{{ __('No visits today') }}</p>
        </div>
    @endif
</div>