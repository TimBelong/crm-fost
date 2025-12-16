@php use App\Livewire\Forms\SupplierForm;use App\Models\Suppliers; @endphp
@php
    /**
     * @var Suppliers $supplier
     * @var SupplierForm $form
     */
@endphp

<div wire:ignore.self>
    <div class="row mb-10">
        <div class="col-lg-4">
            <div class="card">
                <!--begin::Form-->
                <form id="{{$action}}_supplier_form" class="card-body px-2" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.company_id" name="company_id"/>

                   <div class="row">
                       <!--begin::Input group-->
                       <div class="fv-row mb-3 col-lg-6">
                           <!--begin::Label-->
                           <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                               {{ __('Company Name') }}
                           </label>
                           <!--end::Label-->
                           <!--begin::Input-->
                           <input type="text" wire:model="form.company_name" name="company_name"
                                  class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                  placeholder="{{ __('Company Name') }}"/>
                           <!--end::Input-->
                           @error('form.company_name')
                           <span class="text-danger">{{ __($message) }}</span>
                           @enderror
                       </div>
                       <!--end::Input group-->

                       <!--begin::Input group-->
                       <div class="fv-row mb-3 col-lg-6">
                           <!--begin::Label-->
                           <label class="fw-semibold fs-7 mb-1 text-nowrap">
                               {{ __('ICO') }}
                           </label>
                           <!--end::Label-->
                           <!--begin::Input-->
                           <input type="text" wire:model="form.ico" name="ico"
                                  class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                  placeholder="{{ __('ICO') }}"/>
                           <!--end::Input-->
                           @error('form.ico')
                           <span class="text-danger">{{ __($message) }}</span>
                           @enderror
                       </div>
                       <!--end::Input group-->

                       <!--begin::Input group-->
                       <div class="fv-row mb-3 col-lg-6">
                           <!--begin::Label-->
                           <label for="suppliers_activities_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                               {{__('Activity') }}
                           </label>
                           <!--end::Label-->
                           <!--begin::Input-->
                           <select id='suppliers_activities_select'
                                   class="form-select form-select-sm form-select-solid ticket_assignees_select"
                                   data-control="select2"
                                   data-route="{{ route('suppliers.activities.list') }}"
                                   data-event-name="supplier.change.activities"
                                   data-event-name-unselect="supplier.unselect.activities"
                                   data-create-event-name="supplier.create.activity"
                                   data-placeholder="{{__('Select an option')}}"
                                   name="form.activities_id"
                                   multiple="multiple">
                               @foreach($form->getActivitiesId() ?? [] as $activity)
                                   <option value="{{ Arr::get($activity, 'id') }}" selected>
                                       {{ Arr::get($activity, 'text') }}
                                   </option>
                               @endforeach
                           </select>
                           <!--end::Input-->
                           @error('form.activities_id')
                           <span class="text-danger">{{ $message }}</span>
                           @enderror
                       </div>
                       <!--end::Input group-->

                       <!--begin::Input group-->
                       <div class="fv-row mb-3 col-lg-6">
                           <!--begin::Label-->
                           <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                               {{ __('Contact person') }}
                           </label>
                           <!--end::Label-->
                           <!--begin::Input-->
                           <input type="text" wire:model="form.contact_person" name="contact_person"
                                  class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                  placeholder="{{ __('Contact person') }}"/>
                           <!--end::Input-->
                           @error('form.contact_person')
                           <span class="text-danger">{{ __($message) }}</span>
                           @enderror
                       </div>
                       <!--end::Input group-->

                       <!--begin::Input group-->
                       <div class="fv-row mb-3 col-lg-6">
                           <!--begin::Label-->
                           <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                               {{ __('Phone') }}
                           </label>
                           <!--end::Label-->
                           <!--begin::Input-->
                           <input type="text" wire:model="form.phone" name="phone"
                                  class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                  placeholder="{{ __('Phone') }}"/>
                           <!--end::Input-->
                           @error('form.phone')
                           <span class="text-danger">{{ __($message) }}</span>
                           @enderror
                       </div>
                       <!--end::Input group-->

                       <!--begin::Input group-->
                       <div class="fv-row mb-3 col-lg-6">
                           <!--begin::Label-->
                           <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                               {{ __('Email') }}
                           </label>
                           <!--end::Label-->
                           <!--begin::Input-->
                           <input type="email" wire:model="form.email" name="email"
                                  class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                  placeholder="{{ __('Email') }}"/>
                           <!--end::Input-->
                           @error('form.email')
                           <span class="text-danger">{{ __($message) }}</span>
                           @enderror
                       </div>
                       <!--end::Input group-->

                       <!--begin::Input group-->
                       <div class="fv-row mb-3 col-lg-6">
                           <!--begin::Label-->
                           <label class="fw-semibold fs-7 mb-1 text-nowrap">
                               {{ __('Contract Until Date') }}
                           </label>
                           <!--end::Label-->
                           <!--begin::Input-->
                           <input class="form-control form-control-sm form-control-solid"
                                  placeholder="{{ __('Pick a date') }}"
                                  data-plugin="flatpickr"
                                  data-control="datepicker"
                                  id="contract_until_date_datepicker"
                                  data-saved-date="{{ $form->getContractUntilDate() }}"
                                  data-event-name="supplier.change.contract_until_date"
                                  wire:model="form.contract_until_date"
                                  name="contract_until_date"/>
                           <!--end::Input-->
                           @error('form.contract_until_date')
                           <span class="text-danger">{{ __($message) }}</span>
                           @enderror
                       </div>
                       <!--end::Input group-->
                   </div>

                    <!--begin::Actions-->
                    <div class="text-end pt-5">
                        <a href="{{ route('suppliers.index') }}"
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
                <div class="card-body" id="supplier-file-block-ui-target">
                    <div class="files-form-wrapper pb-3">
                        <ul id="filesTabsNav" class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                            <li class="nav-item">
                                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_1">
                                    {{ __('Contract') }}
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_2">
                                    {{ __('Price lists') }}
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#kt_tab_pane_3">
                                    {{ __('Attachments') }}
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel">
                                @include('pages.suppliers.livewire._partials.contract-file-dz-area')
                            </div>
                            <div class="tab-pane fade show" id="kt_tab_pane_2" role="tabpanel">
                                @include('pages.suppliers.livewire._partials.price-list-file-dz-area')
                            </div>
                            <div class="tab-pane fade show" id="kt_tab_pane_3" role="tabpanel">
                                @include('pages.suppliers.livewire._partials.attachments-dz-area')
                            </div>
                        </div>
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
            initDragAndDrop();
            Livewire.hook('morph.updated', ({el, component}) => {
                if (el.id === 'kt_tab_pane_3') {
                    initActiveTab();
                    initDragAndDrop();
                }
            });
        });
    </script>
@endpush