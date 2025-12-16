@php use App\Livewire\Orders\OrderComponent;  @endphp
@php
    /**
     * @var OrderComponent $this
     */
@endphp
<div class="modal fade kt_modal_update_order_until_date"
     id="kt_modal_update_order_until_date_{{$this->order?->getId()}}" tabindex="-1"
     data-bs-keyboard="false" aria-hidden="true"
     data-lw-event="modal.update.order_until_date"
     data-order-id="{{ $this->order?->getId() }}"
     wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_update_order_until_date_{{$this->order?->getId()}}">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __('Edit Order Visit Date') }}
                </h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                    {!! getIcon('cross', 'fs-1') !!}
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->

            <!--begin::Modal body-->
            <div class="modal-body px-5 my-7">
                <!--begin::Form-->
                <div class="tab-content" id="formTabsContent_{{$this->order?->getId()}}">
                    <!--begin::Form-->
                    <div>
                        <form class="form" action="#" wire:submit="save" wire:ignore.self>
                            <input type="hidden" value="{{ $this->order?->branch->getId() }}"
                                   name="branch_id_{{$this->order?->getId()}}"
                                   id="client_branch_select_{{$this->order?->getId()}}"/>
                            <input type="hidden" value="{{ $this->order?->getType() }}"
                                   id="order_type_select_{{$this->order?->getId()}}"/>
                            <!--begin::Input-->
                            <select class="form-select form-select-sm form-select-solid select2-hidden-accessible"
                                    data-control="select2"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-route="{{ route('visits-schedule.list') }}"
                                    data-event-name="order.change.visits"
                                    data-event-name-unselect="order.unselect.visits"
                                    data-depends-on-select="#client_branch_select_{{$this->order?->getId()}},#order_type_select_{{$this->order?->getId()}}"
                                    data-depends-on-param="branch_id,order_type"
                                    name="form.visits_id[]"
                                    multiple="multiple"
                                    data-hide-search="true">
                                @foreach($this->form->getVisitsId() ?? [] as $visit)
                                    <option value="{{ Arr::get($visit, 'id') }}" selected>
                                        {{ Arr::get($visit, 'text') }}
                                    </option>
                                @endforeach
                            </select>
                            <!--end::Input-->
                            @error('form.visits_id')
                            <span class="text-danger">{{ __($message) }}</span>
                            @enderror
                            <!--end::Input group-->
                            <!--begin::Actions-->
                            <div class="text-center pt-15">
                                <button type="reset" class="btn btn-sm btn-light me-3" data-bs-dismiss="modal"
                                        aria-label="Close" wire:loading.attr="disabled">
                                    {{__('Discard')}}
                                </button>
                                <button type="submit" id="submit-calendar-event_{{$this->order?->getId()}}"
                                        class="btn btn-sm btn-primary">
                                    <span class="indicator-label" wire:loading.remove>
                                        {{__('Submit')}}
                                    </span>
                                    <span class="indicator-progress" wire:loading>
                                        {{__('Please wait...')}}
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                                    </span>
                                </button>
                            </div>
                            <!--end::Actions-->
                        </form>

                    </div>
                    <!--end::Form-->
                </div>

            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>