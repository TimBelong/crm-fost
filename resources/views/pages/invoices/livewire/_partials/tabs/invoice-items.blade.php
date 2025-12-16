@php

    /**
     * @var \App\Livewire\Forms\InvoicesForm $form
     */
@endphp
<div class="card my-5 pb-5">
    <div class="card-header px-2">
        <div class="card-title">
            <h2 class="mb-0">
                {{__('Invoice items')}}
                ({{ count($form->getInvoiceItems() ?? []) }})
            </h2>
        </div>
        <div class="card-toolbar">
            <button type="button"
                    class="btn btn-sm btn-outline-primary border border-primary custom-hover-text d-flex align-items-center @if($form->getLocked()) disabled-item @endif"
                    wire:click="openInvoiceItemDrawer">
                {{ __('Add item') }}
                <i class="fa fa-sm fa-plus ms-5" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    <div class="card-body px-2">
        <div class="row flex-row">
            @foreach ($form->getInvoiceItems() ?? [] as $index => $item)
                <div class="col-lg-6 col-md-6 col-xl-4 pb-5 d-flex align-items-stretch">
                    <div class="card shadow-sm w-100">
                        <div class="card-header mt-5">
                            <div class="card-title w-100">
                                <h5>{{ __('Visit date') . ': ' . $item->getDateTz() }}</h5>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-column">
                                @if($item->getTransportationRate())
                                    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-2 my-3 p-2 border-start border-info border-3 ps-3 bg-light-info rounded">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-truck text-info me-2"></i>
                                            <p class="card-text mb-0">
                                                <span class="fw-bold">{{ __('Transportation') }}:</span>
                                                <span class="ms-1">{{ $item->getTransportationRate() }}</span>
                                            </p>
                                        </div>

                                        @if($item->getDiscountAvailability())
                                            <div class="d-flex align-items-center ms-0 ms-md-auto">
                                                <i class="fas fa-tag text-success me-2"></i>
                                                <span class="badge bg-success text-white py-1 px-2">
                                                    {{ __('Discount') }}: {{ $item->getDiscount() }}%
                                                </span>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center ms-0 ms-md-auto">
                                                <i class="fas fa-ban text-muted me-2"></i>
                                                <span class="badge bg-light  py-1 px-2 border">
                                                    {{ __('No discount') }}
                                                </span>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <p class="card-text mb-2">
                                    <span class="fw-bold">{{ __('Workers Quantity') }}:</span> {{ $item->getWorkersQty() ?? 0 }}
                                </p>

                                <p class="card-text mb-2">
                                    <span class="fw-bold">{{ __('Total work amount') }}:</span> {{ $item->getTotalWorkAmount() ?? 0 }}
                                </p>

                                @if($item->getWarehouse())
                                    <p class="card-text mb-2">
                                        <span class="fw-bold">{{ __('Warehouse') }}:</span> {{ $item->getWarehouse() }}
                                    </p>
                                @endif

                                <p class="card-text mt-2 text-end fw-bold">
                                    {{ __('Total') }}: {{ $item->getTotalPrice() }}
                                </p>

                                @if($errors->has("{$index}.wage_rates") || $errors->has("{$index}.wage_rates.*"))
                                    <div class="alert alert-danger p-2 mt-2">
                                        @if($errors->has("{$index}.wage_rates"))
                                            <p class="mb-1">{{ __('Wage rates are required') }}</p>
                                        @endif

                                        @if($errors->has("{$index}.wage_rates.*.id"))
                                            <p class="mb-1">{{ __('ID error: Wage rate ID is required') }}</p>
                                        @endif

                                        @if($errors->has("{$index}.wage_rates.*.amount"))
                                            <p class="mb-1">{{ __('Amount error: Amount must be a positive number') }}</p>
                                        @endif

                                        @if($errors->has("{$index}.wage_rates.*.hours"))
                                            <p class="mb-1">{{ __('Hours error: Hours must be a positive number') }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end">
                            <button type="button"
                                    class="btn btn-sm btn-warning fs-8 py-2 px-3 me-1 @if($form->getLocked()) disabled-item @endif"
                                    wire:click="editInvoiceItem({{ $index }})">
                                <span class="fa fa-pencil"></span>
                                <span class="d-none d-sm-inline">{{ __('Edit') }}</span>
                            </button>
                            <button type="button"
                                    class="btn btn-sm btn-danger fs-8 py-2 px-3 @if($form->getLocked()) disabled-item @endif"
                                    wire:click="removeInvoiceItem({{ $index }})">
                                <span class="fa fa-trash"></span>
                                <span class="d-none d-sm-inline">{{ __('Delete') }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach

            @if(count($form->getInvoiceItems() ?? []) === 0)
                <div class="col-12">
                    <div class="alert alert-info d-flex align-items-center p-5">
                        <i class="fas fa-info-circle fs-2 me-4"></i>
                        <div class="d-flex flex-column">
                            <h4 class="mb-1 text-dark">{{ __('No invoice items') }}</h4>
                            <span>{{ __('Click "Add item" button to create your first invoice item') }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@include('pages.invoices.livewire._partials.drawer-invoice-item')
