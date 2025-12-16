@php use App\Livewire\Forms\InvoicesForm;
use App\Livewire\Invoices\Components\InvoiceComponent;     @endphp
@php
    /**
     * @var InvoiceComponent $this
     * @var InvoicesForm $form
     */
@endphp


<div wire:ignore.self>
    <div class="row mb-10">

        <div class="col-lg-12">
            <div class="files-form-wrapper pb-3">
                <div class="tabs">
                    <ul id="invoicesTabsNav" class="nav nav-tabs tabs-custom tabs-effect-scale tabs-theme-1">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_1">
                                <i class="icon-book"></i>{{ __('Form') }}
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_2">
                                <i class="icon-file"></i>{{ __('Attachments') }}
                            </button>
                        </li>
                    </ul>

                    @if ($form->errorMessage)
                        <div class="mt-10 alert alert-danger">
                            <p class="m-0">{{__($form->errorMessage)}}</p>
                        </div>
                    @endif

                    
                </div>
               
                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                        <div class="col-lg-12">
                            <form id="{{$action}}_invoices_form" action="#" wire:submit="save">
                                <!--begin::Input group-->
                                <div class="col-12">
                                    @include('pages.invoices.livewire._partials.tabs.form', ['form' => $form])
                                </div>
                                <div class="col-12">
                                    @include('pages.invoices.livewire._partials.tabs.invoice-items', ['form' => $form])
                                </div>
                                <div class="col-12">
                                    @include('pages.invoices.livewire._partials.tabs.invoice-materials', ['form' => $form])
                                </div>

                                <div class="d-flex align-items-center justify-content-end p-10">
                                    <h2 class="me-20">
                                        {{__('Total') }}:
                                    </h2>
                                    <h2>{{ $this->calculateTotal() }}</h2>
                                </div>

                                <div class="text-end px-5">
                                    <button type="button"
                                        class="btn btn-sm me-3 @if($form->getLocked()) btn-info @else btn-warning @endif"
                                        wire:click="lockInvoice" wire:loading.attr="disabled">
                                        <span class="indicator-label" wire:loading.remove wire:target="lockInvoice">
                                            @if($form->getLocked())
                                                {{__('Unlock')}}
                                            @else
                                                {{__('Lock')}}
                                            @endif
                                        </span>
                                        <span class="indicator-progress" wire:loading wire:target="lockInvoice">
                                            <span class="spinner-border spinner-border-sm align-middle"></span>
                                        </span>
                                    </button>
                                    
                                    @if($action === 'update')
                                        <button type="button" class="btn btn-sm btn-success me-3" wire:click="exportPdf"
                                            wire:loading.attr="disabled">
                                            <span class="indicator-label" wire:loading.remove wire:target="exportPdf">
                                                <i class="fa fa-file-pdf me-2"></i>{{__('Export to PDF')}}
                                            </span>
                                            <span class="indicator-progress" wire:loading wire:target="exportPdf">
                                                <span class="spinner-border spinner-border-sm align-middle"></span>
                                            </span>
                                        </button>
                                    @endif
                                    
                                    <a href="{{ route('orders.index') }}" class="btn btn-sm btn-light me-3"
                                        wire:loading.attr="disabled">
                                        {{__('Back')}}
                                    </a>
                                    <button type="submit" class="btn btn-sm btn-primary" wire:loading.attr="disabled">
                                        <span class="indicator-label" wire:loading.remove wire:target="save">
                                            {{__('Submit')}}
                                        </span>
                                        <span class="indicator-progress" wire:loading wire:target="save">
                                            {{__('Please wait...')}}
                                            <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="kt_tab_pane_2" role="tabpanel">
                        <div class="card bordless-card">
                            <div class="card-body">
                                @include('pages.invoices.livewire._partials.attachments-dz-area')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <livewire:comments.modal></livewire:comments.modal>
</div>

@push('scripts')
    @include('pages.invoices.livewire._scripts.init-attachments-dz')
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

            Livewire.hook('morph.updated', ({ el, component }) => {
                if (el.id === 'kt_tab_pane_2') {
                    initActiveTab();
                }
            });

            let drawerElement = document.querySelector("#kt_drawer_invoice_item");
            let drawer = KTDrawer.getInstance(drawerElement);

            if (!drawer) {
                drawer = new KTDrawer(drawerElement);
            }

            Livewire.on('invoice-item-drawer-open', () => {
                drawer.show();
            });

            Livewire.on('invoice-item-drawer-close', () => {
                drawer.hide();
            });

            document.querySelector('#kt_drawer_invoice_item_close').addEventListener('click', () => {
                Livewire.dispatch('closeInvoiceItemDrawer');
            });
        });
    </script>
@endpush