@php use App\Enums\VisitStatuses;use App\Enums\VisitTypes;use App\Models\VisitsSchedule;use Carbon\Carbon;use Illuminate\Support\Facades\Auth; @endphp
@php

    /**
     * @var VisitsSchedule $visit
     * @var VisitsSchedule $originalVisit
     */
@endphp

<div class="col-12 mb-4">
    <div class="card">
        <div class="card-header px-2 min-h-50px">
            <div class="card-toolbar w-100 m-0 d-flex align-items-center justify-content-end">
                @if (Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                    @if ($visit->hasInvoice())
                        <a href="{{ route('invoices.update', ['invoice' => $visit->invoice]) }}"
                           class="btn btn-sm btn-light-primary text-nowrap p-2 me-2">
                            {{ __('Invoice') }}
                        </a>
                    @endif
                    <livewire:visits-schedule.print-order-files :visit="$visit"></livewire:visits-schedule.print-order-files>
                    <form action="{{route('visits-schedule.export-pdf', ['visitId' => $visit->getId()])}}" method="post"
                          target="_blank">
                        @csrf
                        <button class="dropzone-select btn btn-sm btn-light-primary text-nowrap p-2 w-75px mt-0 mb-0 me-2">{{__('Export')}}</button>
                    </form>
                    <button class="btn btn-sm btn-light-primary text-nowrap p-2 me-2 mt-0 mb-0"
                            data-visit-id="{{ $visit->getId() }}"
                            data-bs-toggle="modal"
                            data-bs-target="#kt_modal_extend_visit">
                        {{__('Next visit')}}
                    </button>
                    <button class="btn btn-icon btn-sm {{ $originalVisit->comments()->count() > 0  ? 'btn-light-success' : 'btn-light-primary'}} me-2"
                            data-module="comments"
                            data-record-id="{{ $originalVisit->getId() }}"
                            data-record-instance="{{ getClassName($originalVisit::class) }}">
                        <i class="bi bi-chat-square-text-fill"></i>
                    </button>
                    <button class="btn btn-icon btn-sm btn-light-primary"
                            data-visit-id="{{ $visit->getId() }}"
                            data-bs-toggle="modal"
                            data-bs-target="#kt_modal_update_visit">
                        <i class="bi bi-pencil-fill"></i>
                    </button>
                @endif
            </div>
        </div>
        <!--begin::Form-->
        <div class="card-body p-2">
            <!--begin::Scroll-->
            <table class="table table-striped table-bordered">
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{ __('Branch') }}
                        </h3>
                    </th>
                    <td>
                        {{$visit->clientBranch->getLabel()}}
                    </td>
                </tr>
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{ __('Visit type') }}
                        </h3>
                    </th>
                    <td>
                        {{ VisitTypes::getLabel($visit->getType()) }}
                    </td>
                </tr>
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{__('Car')}}
                        </h3>
                    </th>
                    <td>
                        {{$visit->car?->getLabel() ?? '-'}}
                    </td>
                </tr>
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{__('Employee')}}
                        </h3>
                    </th>
                    <td>
                        {{$visit->employee?->label() ?? '-'}}
                    </td>
                </tr>
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{ __('Visit date') }}
                        </h3>
                    </th>
                    <td>
                        {{Carbon::parse($visit->date)?->tz(config('app.timezone_display'))->format('d.m.Y') }}
                    </td>
                </tr>
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{ __('Orders') }}
                        </h3>
                    </th>
                    <td>
                        @if($visit->activeOrdersWithParent()->isNotEmpty())
                            <ul class="list-unstyled d-flex flex-wrap align-items-center m-0" style="gap:10px">
                                @foreach($visit->activeOrdersWithParent() as $order)
                                    <li>
                                        <a href="{{ route('orders.show', ['order' => $order->getId()]) }}"
                                           class="menu-link fs-.7"
                                           data-client-id="{{ $order->getId() }}">
                                            {{ $order->getOrderNumber() }}
                                        </a>
                                        <i class="fa fa-link" style="cursor: pointer"></i>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            {{'-'}}
                        @endif
                    </td>
                </tr>
                @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']) || $visit->getManagerApproved())
                    <tr>
                        <th>
                            <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                                {{ __('Start of work') }}
                            </h3>
                        </th>
                        <td>
                            {{$visit->getWorkStartDatetime()?->tz(config('app.timezone_display'))?->format('d.m.Y H:i') ?? '-'}}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                                {{ __('End of work') }}
                            </h3>
                        </th>
                        <td>
                            {{$visit->getWorkEndDatetime()?->tz(config('app.timezone_display'))?->format('d.m.Y H:i') ?? '-'}}
                        </td>
                    </tr>
                @endif
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{__('Status')}}
                        </h3>
                    </th>
                    <td>
                        {{ VisitStatuses::getLabel($visit->getStatus()) ?? '-' }}
                    </td>
                </tr>
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            {{__('Staff working')}}
                        </h3>
                    </th>
                    <td>
                        {{ $visit->getStaffQty() }}
                    </td>
                </tr>
                <tr>
                    <th>
                        <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                            <label for="manager-approved-check-{{ $visit->getId() }}">
                                {{__('Manager approved')}}
                            </label>
                        </h3>
                    </th>
                    <td>
                        <div class="form-check">
                            <input
                                    class="form-check-input approve-checkbox"
                                    type="checkbox"
                                    value="manager"
                                    @disabled(Auth::user()->hasAnyRole(['client']))
                                    @if($visit->getManagerApproved()) checked @endif
                                    id="manager-approved-check-{{ $visit->getId() }}"/>
                        </div>
                    </td>
                </tr>
                @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']) || $visit->getManagerApproved())
                    <tr>
                        <th>
                            <h3 class="fw-semibold fs-6 mb-0 text-nowrap">
                                <label for="client-approved-check-{{ $visit->getId() }}">
                                    {{__('Client approved')}}
                                </label>
                            </h3>
                        </th>
                        <td>
                            <div class="form-check">
                                <input class="form-check-input approve-checkbox"
                                       @if($visit->getClientApproved()) checked @endif
                                       type="checkbox" value="admin" id="client-approved-check-{{ $visit->getId() }}"/>
                            </div>
                        </td>
                    </tr>
                @endif
            </table>
        </div>
    </div>
</div>