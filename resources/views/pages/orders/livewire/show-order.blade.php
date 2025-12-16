@php
    declare(strict_types=1);

    use App\Enums\OrderStatuses; use App\Enums\OrderWorkStatuses; use App\Enums\OrderTypes;use App\Livewire\Forms\OrderForm;use App\Models\Orders;use App\Models\VisitsSchedule; use Carbon\Carbon;
    use Illuminate\Support\Facades\Auth; use App\Enums\FileTypes;

@endphp
@php
    /**
     * @var OrderForm $form
     * @var VisitsSchedule $visit
     * @var Orders $order
     */
@endphp

<div wire:ignore.self>
    <div class="row">
        <div class="col-lg-4 mb-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">

                    </h3>
                    <div class="card-toolbar">
                        @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                            <a href="{{ route('orders.update', $form->getOrder()) }}"
                               class="btn btn-sm btn btn-primary">
                                {{ __('Edit') }}
                            </a>
                        @endif
                    </div>
                </div>
                <!--begin::Form-->
                <div class="card-body">
                    <!--begin::Scroll-->
                    <table class="table table-striped table-bordered">
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Order Number') }}
                                </h3>
                            </th>
                            <td>
                                @include('pages.orders.columns._order-number', ['orderNumber' => $form->getOrderNumber()])
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{__('Order Type')}}
                                </h3>
                            </th>
                            <td>
                                {{ OrderTypes::getLabel($form->getType()) ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class=" fw-semibold fs-6 mb-2">
                                    {{__('Status')}}
                                </h3>
                            </th>
                            <td>
                                {{ OrderStatuses::getLabel($form->getStatus()) ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class=" fw-semibold fs-6 mb-2">
                                    {{__('Work Status')}}
                                </h3>
                            </th>
                            <td>
                                {{ OrderWorkStatuses::getLabel($form->getWorkStatus()) ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class=" fw-semibold fs-6 mb-2">
                                    {{__('Work Start Time')}}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getWorkStartTime() ? Carbon::parse($form->getWorkStartTime())->tz(config('app.timezone_display'))->format('d.m.Y H:i') : '-' }}

                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class=" fw-semibold fs-6 mb-2">
                                    {{__('Work End Time')}}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getWorkEndTime() ? Carbon::parse($form->getWorkEndTime())->tz(config('app.timezone_display'))->format('d.m.Y H:i') : '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{__('Branch')}}
                                </h3>
                            </th>
                            <td>
                                @if ($form->getClientBranchId() && $form->getBranchName())
                                    {{$form->getBranchName()}}
                                @elseif ($form->getClientBranchId())
                                    {{$form->getClientBranchId()}}
                                @elseif ($form->getBranchName())
                                    {{$form->getBranchName()}}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{__('Visit date')}}
                                </h3>
                            </th>
                            <td>
                                @if($order->visits->isNotEmpty())
                                    <ul class="list-unstyled d-flex flex-wrap align-items-center m-0" style="gap:10px">
                                        @foreach($order->visits as $visit)
                                            <li>
                                                <a href="{{ route('visits-schedule.show', ['visitId' => $visit->getId()]) }}"
                                                   class="menu-link fs-.7"
                                                   data-client-id="{{ $visit->getId() }}">
                                                    {{ Carbon::parse($visit->getDate())->format('d.m.Y')  }}
                                                </a>
                                                <i class="fa fa-link" style="cursor: pointer"></i>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    {{ '-' }}
                                @endif

                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Date Until') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getUntilDate() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('HMG/EXT') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getHmg() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Realization') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getRealization() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('DPH/PDP') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getDph() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Order note') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getNote() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Order') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getRowOrder() ?: '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Invoice Number') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getInvoiceNumber() ?: '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Invoice Date') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getInvoiceDate() ?: '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Workers Quantity') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getWorkersQuantity() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Working Hours') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getWorkersHours() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Price per Hour') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getPricePerHour() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Warehouse') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getWarehouse() ?: '-' }}
                            </td>
                        </tr>
                        <tr>
                            <th>
                                <h3 class="fw-semibold fs-6 mb-2">
                                    {{ __('Delivery') }}
                                </h3>
                            </th>
                            <td>
                                {{ $form->getDelivery() ?: '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body">
                    <div class="files-form-wrapper pb-3">
                        <ul id="filesTabsNav" class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_1">
                                    {{ __('Main file') }}
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_2">
                                    {{ __('Attachments') }}
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_3">
                                    {{ __('Photos before') }}
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_4">
                                    {{ __('Photos after') }}
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_5">
                                    {{ __('Videos') }}
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                                <livewire:files.single-file-manager :file="$file" :fileType="FileTypes::ORDER" :key="'order-main-file-' . session()->getId()"/>
                            </div>
                            <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                                <livewire:files.files-manager :attachments="$attachments" :key="'order-attachments-' . session()->getId()"/>
                            </div>
                            <div class="tab-pane fade" id="kt_tab_pane_3" role="tabpanel">
                                <livewire:files.files-manager :attachments="$order->visitFilesBefore" :key="'order-attachments-' . session()->getId()"/>
                            </div>
                            <div class="tab-pane fade" id="kt_tab_pane_4" role="tabpanel">
                                <livewire:files.files-manager :attachments="$order->visitFilesAfter" :key="'order-attachments-' . session()->getId()"/>
                            </div>
                            <div class="tab-pane fade" id="kt_tab_pane_5" role="tabpanel">
                                <livewire:files.video-gallery
                                        :order="$order"
                                        :type="FileTypes::ORDER_VISIT"
                                        :relationId="$order->getId()"
                                        :key="'order-videos-' . session()->getId()"/>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    @include('pages.orders.livewire._scripts.lightbox')
@endpush
