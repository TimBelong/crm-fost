@php use App\Models\Tickets; use App\Livewire\Forms\MigrateTicketsForm; use App\Models\Employees; use App\Enums\TicketStatuses; @endphp
@php
    /**
     * @var Tickets $ticket
     * @var MigrateTicketsForm $form
     * @var Employees $employee
     */
@endphp
<div class="modal fade" id="kt_modal_migrate_ticket" tabindex="-1" aria-hidden="true" wire:ignore.self>
    <!--begin::Modal dialog-->
    <div class="modal-dialog modal-dialog-centered mw-650px">
        <!--begin::Modal content-->
        <div class="modal-content">
            <!--begin::Modal header-->
            <div class="modal-header" id="kt_modal_migrate_ticket_header">
                <!--begin::Modal title-->
                <h2 class="fw-bold">
                    {{ __( 'Migrate tickets') }}
                </h2>
                <!--end::Modal title-->
                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-icon-primary" data-bs-dismiss="modal" aria-label="Close">
                    {!! getIcon('cross','fs-1') !!}
                </div>
                <!--end::Close-->
            </div>
            <!--end::Modal header-->
            <!--begin::Modal body-->
            <div class="modal-body px-5 my-7">
                <!--begin::Form-->
                <form id="kt_modal_migrate_ticket_form" class="form" action="#" wire:submit="save">
                    <input type="hidden" wire:model="form.company_id" name="company_id"/>
                    <!--begin::Scroll-->
                    <div class="d-flex flex-column scroll-y px-5 px-lg-10" id="kt_modal_migrate_ticket_scroll">
                        <!--begin::Input group-->
                        <div class="fv-row mb-7">
                            <!--begin::Label-->
                            <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                {{ __('From employee') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input type="text"
                                   name="form.from_employee_id"
                                   value="{{ $form->from_employee ? $form->from_employee->label() : '' }}"
                                   class="form-control form-control-sm form-control-solid mb-3 mb-lg-0 disabled-item"
                                   placeholder="{{ __('Employee') }}"
                            />
                            <!--end::Input-->
                            @error('form.from_employee_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-3" wire:ignore>
                            <!--begin::Label-->
                            <label for="ticket_employee_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                {{__('To employee') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='ticket_employee_select'
                                    class="form-select form-select-sm form-select-solid ticket_employee_select"
                                    data-control="select2"
                                    data-route="{{ route('tickets.assignees.list') }}"
                                    data-event-name="tickets.migrate.employee"
                                    data-placeholder="{{__('Select an option')}}"
                                    wire:model="form.to_employee_id"
                                    data-dropdown-parent="#kt_modal_migrate_ticket"
                                    name="form.to_employee_id">
                                <option value="{{$form->getToEmployeeId()}}" selected="selected">
                                    {{ $form->toEmployeeLabel() }}
                                </option>
                            </select>
                            <!--end::Input-->
                            @error('form.to_employee_id')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                        <!--begin::Input group-->
                        <div class="fv-row mb-3"
                             id="due_date_container">
                            <!--begin::Label-->
                            <label for="due_date_datepicker" class="fw-semibold fs-7 mb-1 text-nowrap">
                                {{ __('Due date') }}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <input class="form-control form-control-sm form-control-solid"
                                   placeholder="{{ __('Pick a date') }}"
                                   id="due_date_datepicker"
                                   data-plugin="flatpickr"
                                   data-saved-date="{{ $form->getDueDateTz() }}"
                                   data-control="datetime-picker"
                                   data-event-name="tickets.migrate.due_date"
                                   wire:model="form.due_date"
                                   name="form.due_date"/>
                            <!--end::Input-->
                            @error('form.due_date')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->
                        <!--Begin::Input group-->
                        <div class="fv-row mb-3" wire:ignore>
                            <!--begin::Label-->
                            <label for="ticket_statuses_select" class=" fw-semibold fs-7 mb-1 text-nowrap">
                                {{__('Status')}}
                            </label>
                            <!--end::Label-->
                            <!--begin::Input-->
                            <select id='ticket_statuses_select'
                                    class="form-select form-select-sm form-select-solid ticket_statuses_select"
                                    data-control="select2"
                                    data-event-name="tickets.migrate.status"
                                    data-event-name-unselect="tickets.unselect.status"
                                    data-placeholder="{{__('Select an option')}}"
                                    data-allow-clear="false"
                                    name="form.migrate_statuses"
                                    wire:model="form.migrate_statuses"
                                    multiple="multiple"
                                    data-hide-search="true">
                                @foreach(TicketStatuses::ticketMigrateListData() as $status => $label)
                                    <option></option>
                                    <option value="{{ $status }}" data-index="{{$loop->iteration}}">
                                        {{ __($label) }}
                                    </option>
                                @endforeach
                            </select>
                            <!--end::Input-->
                            @error('form.migrate_statuses')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <!--end::Input group-->

                        <div class="fv-row mt-7">
                            <h5 class="fw-bold">{{ __('Tickets') }}</h5>
                            <ul class="list-unstyled d-flex flex-wrap align-items-center m-0" style="gap:10px">
                                @if($form->filtered_tickets !== null)
                                    @forelse($form->filtered_tickets as $ticket)
                                        <li>
                                            <a href="{{ route('tickets.show', ['ticketId' => $ticket->getId()]) }}"
                                               class="text-decoration-none">
                                                {{ $ticket->title }}
                                            </a>
                                            <i class="fa fa-link" style="cursor: pointer"></i>
                                        </li>
                                    @empty
                                        <li class="list-group-item text-muted">
                                            {{ __('No tickets found') }}
                                        </li>
                                    @endforelse
                                @endif
                            </ul>
                        </div>
                        <!--end::Input group-->
                    </div>
                    <!--end::Scroll-->
                    <!--begin::Actions-->
                    <div class="text-end pt-15">
                        <button type="reset"
                                class="btn btn-sm btn-light me-3"
                                data-bs-dismiss="modal"
                                aria-label="Close"
                                wire:loading.attr="disabled">
                            {{__('Discard')}}
                        </button>
                        <button type="submit" class="btn btn-sm btn-primary">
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
                <!--end::Form-->
            </div>
            <!--end::Modal body-->
        </div>
        <!--end::Modal content-->
    </div>
    <!--end::Modal dialog-->
</div>
