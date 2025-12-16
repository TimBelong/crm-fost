@php
    use App\Enums\OrderWorkStatusesExtended;
@endphp

<div class="col mb-5">
    <div class="row gy-5 gx-xl-10">
        <div class="col-12">
            <div class="card h-lg-100">
                <!--begin::Header-->
                <div class="card-header pt-5">
                    <!--begin::Title-->
                    <div class="card-title d-flex flex-column">
                        <!--begin::Info-->
                        <div class="d-flex align-items-center">
                            <!--begin::Amount-->
                            <span class="fs-1 fw-bold text-gray-900 me-2 lh-1 ls-n2">
                                {{ $totalOrders }}
                            </span>
                            <!--end::Amount-->
                        </div>
                        <!--end::Info-->

                        <!--begin::Subtitle-->
                        <span class="text-gray-500 pt-1 fw-semibold fs-6">
                            {{ __('Total orders') }}
                        </span>
                        <!--end::Subtitle-->
                    </div>
                    <!--end::Title-->

                    <!--begin::Toolbar-->
                    <div class="card-toolbar">
                        <div class="d-flex align-items-center">
                            <!--begin::Previous Month-->
                            <button wire:click="previousMonth"
                                    class="btn btn-sm btn-icon btn-color-primary btn-active-light-primary me-2"
                                    title="{{ __('Previous month') }}" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="previousMonth">
                                    <i class="fas fa-chevron-left fs-4"></i>
                                </span>
                                <span wire:loading wire:target="previousMonth">
                                    <span class="spinner-border spinner-border-sm" role="status"></span>
                                </span>
                            </button>
                            <!--end::Previous Month-->

                            <!--begin::Current Month-->
                            <button class="btn btn-sm btn-light btn-active-primary me-2 fs-8"
                                    title="{{ __('Current month') }}" wire:loading.attr="disabled">
                                {{ __($monthName) }} {{ $yearNumber }}
                            </button>
                            <!--end::Current Month-->

                            <!--begin::Next Month-->
                            <button wire:click="nextMonth"
                                    class="btn btn-sm btn-icon btn-color-primary btn-active-light-primary"
                                    title="{{ __('Next month') }}" wire:loading.attr="disabled">
                                <span wire:loading.remove wire:target="nextMonth">
                                    <i class="fas fa-chevron-right fs-4"></i>
                                </span>
                                <span wire:loading wire:target="nextMonth">
                                    <span class="spinner-border spinner-border-sm" role="status"></span>
                                </span>
                            </button>
                            <!--end::Next Month-->
                        </div>
                    </div>
                    <!--end::Toolbar-->
                </div>
                <!--end::Header-->

                <!--begin::Card body-->
                <div class="card-body pt-2 pb-4">
                    <!--begin::Labels-->
                    <div class="row">
                        <div class="col-4">
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center my-1">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-primary me-3"></div>
                                <!--end::Bullet-->

                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">
                                    {{ __('Regular orders') }}
                                </div>
                                <!--end::Label-->

                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">
                                    {{ $regularOrders }}
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center my-1">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-primary me-3"></div>
                                <!--end::Bullet-->

                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">
                                    {{ __('Done regular orders') }}
                                </div>
                                <!--end::Label-->

                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">
                                    {{ $regularOrdersDone }}
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center my-1">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-primary me-3"></div>
                                <!--end::Bullet-->

                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">
                                    {{ __('Cumulative orders') }}
                                </div>
                                <!--end::Label-->

                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">
                                    {{ $cumulativeOrders }}
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->
                        </div>
                        <div class="col-4">
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center my-1">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-primary me-3"></div>
                                <!--end::Bullet-->

                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">
                                    {{ __('Done cumulative orders') }}
                                </div>
                                <!--end::Label-->

                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">
                                    {{ $cumulativeOrdersDone }}
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center my-1">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-primary me-3"></div>
                                <!--end::Bullet-->

                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">
                                    {{ __('Open orders') }}
                                </div>
                                <!--end::Label-->

                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">
                                    {{ $ordersWithoutDoneStatus }}
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->
                            <!--begin::Label-->
                            <div class="d-flex fw-semibold align-items-center my-1">
                                <!--begin::Bullet-->
                                <div class="bullet w-8px h-3px rounded-2 bg-primary me-3"></div>
                                <!--end::Bullet-->

                                <!--begin::Label-->
                                <div class="text-gray-500 flex-grow-1 me-4">
                                    {{ __('Orders Without Notification Mail') }}
                                </div>
                                <!--end::Label-->

                                <!--begin::Stats-->
                                <div class="fw-bolder text-gray-700 text-xxl-end">
                                    {{ $ordersWithoutClientNotificationEmail }}
                                </div>
                                <!--end::Stats-->
                            </div>
                            <!--end::Label-->
                        </div>
                        <div class="col-4">
                            @if(Auth::user()->canAny(['orders.unfinished']) || Auth::user()->hasAnyRole(['superadmin']))
                                <a href="{{ route('orders.index', ['work_status' => OrderWorkStatusesExtended::NOT_DONE]) }}"
                                   class="text-decoration-none">
                                    <!--begin::Label-->
                                    <div class="d-flex fw-semibold align-items-center my-1 position-relative">
                                        <!--begin::Bullet-->
                                        <div class="bullet w-8px h-3px rounded-2 bg-danger me-3"></div>
                                        <!--end::Bullet-->

                                        <!--begin::Label-->
                                        <div class="text-gray-500 flex-grow-1 me-4">
                                            {{ __('Orders Not Done') }}
                                            <i class="fas fa-external-link-alt text-danger opacity-50 ms-2"
                                               style="font-size: 10px;"></i>
                                        </div>
                                        <!--end::Label-->

                                        <!--begin::Stats-->
                                        <div class="fw-bolder text-danger text-xxl-end">
                                            {{ $ordersWorkNotDone }}
                                        </div>
                                        <!--end::Stats-->
                                    </div>
                                    <!--end::Label-->
                                </a>
                            @endif
                        </div>
                    </div>
                    <!--end::Labels-->
                </div>
                <!--end::Card body-->
            </div>
        </div>

    </div>
</div>