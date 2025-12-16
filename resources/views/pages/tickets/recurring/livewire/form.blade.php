@php
    use App\Livewire\Forms\RecurringTicketForm;use App\Models\Clients;use App\Models\Files;use App\Enums\TicketPriorities; use App\Models\Tickets; use App\Enums\TicketTypes; use App\Enums\Recurrence; use App\Enums\TicketStatuses;
@endphp
@php
    /**
     * @var Clients $client
     * @var Files $file
     * @var RecurringTicketForm $form
     * @var Tickets $ticket
     */
@endphp

<div wire:ignore.self>
    <div class="row mb-10">
        <div class="col-lg-12">
            <div class="files-form-wrapper pb-3">
                <div class="tabs">
                    <ul id="ticketsTabsNav" class="nav nav-tabs tabs-custom tabs-effect-scale tabs-theme-1">
                        <li class="nav-item">
                            <button class="nav-link {{ $activeTab === 'kt_tab_pane_1' ? 'active' : '' }}"
                                    data-bs-toggle="tab" data-bs-target="#kt_tab_pane_1"
                                    wire:click="setActiveTab('kt_tab_pane_1')">
                                <i class="icon-book"></i>{{ __('Form') }}
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link {{ $activeTab === 'kt_tab_pane_2' ? 'active' : '' }}"
                                    data-bs-toggle="tab" data-bs-target="#kt_tab_pane_2"
                                    wire:click="setActiveTab('kt_tab_pane_2')">
                                <i class="icon-file"></i>{{ __('Attachments') }}
                                <span class="file-counter badge">{{$fileCounter}}</span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link {{ $activeTab === 'kt_tab_pane_3' ? 'active' : '' }}"
                                    data-bs-toggle="tab" data-bs-target="#kt_tab_pane_3"
                                    wire:click="setActiveTab('kt_tab_pane_3')">
                                <i class="icon-list-alt"></i>{{ __('Activities') }}
                            </button>
                        </li>
                    </ul>
                </div>

                <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade {{ $activeTab === 'kt_tab_pane_1' ? 'show active' : '' }}" id="kt_tab_pane_1" role="tabpanel">
                        <div class="row">
                            <div class="col-lg-8 mb-5">
                                <div class="card">
                                    <!--begin::Form-->
                                    <form id="{{$action}}_ticket_form" class="card-body px-2" action="#" wire:submit="save">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{ __('Subject') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input type="text" wire:model="form.title" name="form.title"
                                                           class="form-control form-control-sm form-control-solid mb-3 mb-lg-0"
                                                           placeholder="{{ __('Subject') }}"/>
                                                    <!--end::Input-->
                                                    @error('form.title')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="fv-row mb-7">
                                                    <!--begin::Label-->
                                                    <label for="ticket_company_select" class="fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Company')}}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='ticket_company_select'
                                                            class="form-select form-select-sm form-select-solid ticket_company_select"
                                                            data-control="select2"
                                                            data-route="{{ route('companies.list') }}"
                                                            data-event-name="tickets.change.company_id"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            wire:model="form.company_id"
                                                            wire:model="form.company_id"
                                                            name="form.company_id"
                                                            data-hide-search="true">
                                                        @if ($form->getCompanyId() === null)
                                                            <option value="0" selected>
                                                                {{ __('All') }}
                                                            </option>
                                                        @else
                                                            <option value="{{$form->getCompanyId()}}" selected>
                                                                {{ $form->companyName() }}
                                                            </option>
                                                        @endif
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.company_id')
                                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <!--end::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label for="ticket_statuses_select"
                                                           class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Status')}}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='ticket_statuses_select'
                                                            class="form-select form-select-sm form-select-solid ticket_statuses_select"
                                                            data-control="select2"
                                                            data-event-name="tickets.change.status"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            data-allow-clear="false"
                                                            name="form.status"
                                                            wire:model="form.status"
                                                            data-hide-search="true">
                                                        @foreach($action === 'add' ? TicketStatuses::activeListData() : TicketStatuses::regularListData() as $status => $label)
                                                            <option></option>
                                                            @if($form->getStatus() === $status)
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
                                                    <!--end::Input-->
                                                    @error('form.status_id')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>

                                            <div class="col-lg-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label for="ticket_departments_select"
                                                           class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Department')}}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='ticket_departments_select'
                                                            class="form-select form-select-sm form-select-solid ticket_departments_select"
                                                            data-control="select2"
                                                            data-route="{{ route('departments.list') }}"
                                                            data-event-name="tickets.change.departments"
                                                            data-event-name-unselect="tickets.unselect.departments"
                                                            multiple="multiple"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            name="form.departments_id"
                                                            data-hide-search="true">
                                                        @foreach($form->getDepartmentsId() ?? [] as $department)
                                                            <option value="{{ Arr::get($department, 'id') }}" selected>
                                                                {{ Arr::get($department, 'text') }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.departments_id')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label for="ticket_supervisor_select"
                                                           class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Supervisor')}}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='ticket_supervisor_select'
                                                            class="form-select form-select-sm form-select-solid ticket_supervisor_select"
                                                            data-control="select2"
                                                            data-route="{{ route('employees.list') }}"
                                                            data-event-name="tickets.change.supervisor_id"
                                                            data-event-name-unselect="tickets.change.supervisor_id"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            wire:model="form.supervisor_id"
                                                            name="form.supervisor_id"
                                                            data-hide-search="true">
                                                        <option value="{{$form->getSupervisorId()}}" selected="selected">
                                                            {{ $form->supervisorLabel() }}
                                                        </option>
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.supervisor_id')
                                                    <span class="text-danger">{{ __($message) }}</span> @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label for="ticket_assignees_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Assignees') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='ticket_assignees_select'
                                                            class="form-select form-select-sm form-select-solid ticket_assignees_select"
                                                            data-control="select2"
                                                            data-route="{{ route('tickets.assignees.list') }}"
                                                            data-event-name="tickets.change.assignees"
                                                            data-event-name-unselect="tickets.unselect.assignees"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            name="form.assignees_id"
                                                            multiple="multiple"
                                                            data-hide-search="true">
                                                        @foreach($form->getAssigneesId() ?? [] as $assignee)
                                                            <option value="{{ Arr::get($assignee, 'id') }}" selected>
                                                                {{ Arr::get($assignee, 'text') }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.assignees_id')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>

                                            <div class="col-lg-6">
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label for="ticket_recurrence_select"
                                                           class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Recurrence') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='ticket_recurrence_select'
                                                            class="form-select form-select-sm form-select-solid ticket_recurrence_select"
                                                            data-control="select2"
                                                            data-event-name="tickets.change.recurrence"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            name="form.recurrence"
                                                            wire:model="form.recurrence"
                                                            data-hide-search="true">
                                                        @foreach(Recurrence::listData() as $recurrence => $label)
                                                            @php
                                                                $recurrenceInDays = Recurrence::toDays($recurrence);
                                                            @endphp
                                                            <option value="{{ $recurrenceInDays }}" {{ $form->getRecurrence() == $recurrenceInDays ? 'selected' : '' }}>
                                                                {{ __($label) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.recurrence')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-lg-6">
                                                <!--begin::Input group-->
                                                <div class="fv-row mb-3">
                                                    <!--begin::Label-->
                                                    <label for="ticket_priority_select" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{__('Priority') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <select id='ticket_priority_select'
                                                            class="form-select form-select-sm form-select-solid ticket_priority_select"
                                                            data-control="select2"
                                                            data-event-name="tickets.change.priority"
                                                            data-placeholder="{{__('Select an option')}}"
                                                            name="form.priority"
                                                            wire:model="form.priority"
                                                            data-hide-search="true">
                                                        @foreach(TicketPriorities::listData() as $priority => $label)
                                                            <option></option>
                                                            @if($form->getPriority() === $priority)
                                                                <option value="{{ $priority }}" selected>
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @else
                                                                <option value="{{ $priority }}">
                                                                    {{ __($label)  }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                    <!--end::Input-->
                                                    @error('form.priority_id')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>

                                            <div class="col-lg-6">
                                                <!--end::Input group-->
                                                <div class="fv-row mb-3"
                                                     id="due_date_container">
                                                    <!--begin::Label-->
                                                    <label for="due_date_datepicker" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{ __('Starting date') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input class="form-control form-control-sm form-control-solid"
                                                           placeholder="{{ __('Pick a date') }}"
                                                           id="due_date_datepicker"
                                                           data-plugin="flatpickr"
                                                           data-control="datetime-picker"
                                                           data-saved-date="{{ $form->getDueDateTz() }}"
                                                           data-event-name="tickets.change.due_date"
                                                           wire:model="form.due_date"
                                                           name="form.due_date"/>
                                                    <!--end::Input-->
                                                    @error('form.due_date')
                                                    <span class="text-danger">{{ __($message) }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>

                                            <div class="col-lg-6">
                                                <!--end::Input group-->
                                                <div class="fv-row mb-3" id="reminder_date_container">
                                                    <!--begin::Label-->
                                                    <label for="due_date_datepicker" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                        {{ __('Reminder date') }}
                                                    </label>
                                                    <!--end::Label-->
                                                    <!--begin::Input-->
                                                    <input class="form-control form-control-sm form-control-solid"
                                                           placeholder="{{ __('Pick a date') }}"
                                                           id="reminder_date_datepicker"
                                                           data-plugin="flatpickr"
                                                           data-control="datetime-picker"
                                                           data-saved-date="{{ $form->getRemindDateTz() }}"
                                                           data-event-name="tickets.change.remind_date"
                                                           wire:model="form.remind_date"
                                                           name="form.remind_date"/>
                                                    <!--end::Input-->
                                                    @error('form.remind_date')
                                                    <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <!--end::Input group-->
                                            </div>

                                            @if($form->infinite === false)
                                                <div class="col-lg-6">
                                                    <!--end::Input group-->
                                                    <div class="fv-row mb-3"
                                                         id="due_date_container">
                                                        <!--begin::Label-->
                                                        <label for="recurring_date_datepicker" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                            {{ __('Ending date') }}
                                                        </label>
                                                        <!--end::Label-->
                                                        <!--begin::Input-->
                                                        <input class="form-control form-control-sm form-control-solid"
                                                               placeholder="{{ __('Pick a date') }}"
                                                               id="recurring_date_datepicker"
                                                               data-plugin="flatpickr"
                                                               data-control="datetime-picker"
                                                               data-saved-date="{{ $form->getRecurringDateTz() }}"
                                                               data-event-name="tickets.change.recurring_date"
                                                               wire:model="form.recurring_date"
                                                               name="form.recurring_date"/>
                                                        <!--end::Input-->
                                                        @error('form.recurring_date')
                                                        <span class="text-danger">{{ __($message) }}</span>
                                                        @enderror
                                                    </div>
                                                    <!--end::Input group-->
                                                </div>
                                            @endif
                                        </div>


                                        <div class="col-lg-6">
                                            <div class="fv-row mb-3">
                                                <label class="fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{ __('Infinite') }}
                                                </label>
                                                <br>
                                                <div class="mt-2 form-check form-switch">
                                                    <input type="checkbox"
                                                           wire:model="form.infinite"
                                                           name="infinite"
                                                           class="form-check-input"
                                                           data-event-name="tickets.change.infinite"
                                                           wire:click="changeInfinite($event.target.checked)"
                                                            {{ $form->getInfinite() ? 'checked' : '' }}/>
                                                </div>
                                                @error('form.email_notifications')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="row mt-5">
                                            <div class="fv-row mb-5">
                                                <!--begin::Label-->
                                                <label for="ticket_content_editor" class="required fw-semibold fs-7 mb-1 text-nowrap">
                                                    {{__('Content') }}
                                                </label>
                                                @error('form.content')
                                                <span class="text-danger">{{ __($message) }}</span>
                                                @enderror
                                                <div class="editor-container" wire:ignore>
                                                    <div id="ticket_content_editor" style="height: 20vh;"
                                                         class="form-control form-control-solid">
                                                        {!! $form->getContent() !!}
                                                    </div>
                                                </div>
                                                <!--end::Label-->
                                            </div>
                                        </div>

                                        <!--begin::Actions-->
                                        <div class="text-end pt-5">
                                            <a href="{{ route('tickets.index') }}"
                                               class="btn btn-light me-3 btn-sm"
                                               wire:loading.attr="disabled">
                                                {{__('Back')}}
                                            </a>
                                            <button type="submit" class="btn btn-primary btn-sm">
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
                            <div class="col-lg-4">
                                @if ($this->ticket instanceof Tickets)
                                    <div class="card">
                                        <div class="card-body px-2">
                                            <div class="mb-10 mx-2 px-5">
                                                <!--begin:: Title-->
                                                <h2 class="fw-bold">
                                                    {{ __('Comments') }}
                                                </h2>
                                                <!--end::Title-->
                                            </div>

                                            <livewire:comments.section
                                                    :record_id="$this->ticket?->getId()"
                                                    :record_instance='getClassName($ticket::class)'>
                                            </livewire:comments.section>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade {{ $activeTab === 'kt_tab_pane_2' ? 'show active' : '' }}" id="kt_tab_pane_2" role="tabpanel">
                        <div class="col-lg-12">
                            <div class="card">
                                <div id="ticket-attachments-block-ui-target" class="card-body pt-0">
                                    @include('pages.tickets.livewire._partials.attachments-dz-area')
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade {{ $activeTab === 'kt_tab_pane_3' ? 'show active' : '' }}" id="kt_tab_pane_3" role="tabpanel">
                        <livewire:audit-logs :logs="$logs"></livewire:audit-logs>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <livewire:comments.modal></livewire:comments.modal>
</div>

@push('scripts')
    <script>
        function initQuill(selector) {
            var quill = new Quill(selector, {
                modules: {
                    toolbar: [
                        [{
                            header: [1, 2, false]
                        }],
                        ['bold', 'italic', 'underline'],
                        ['image', 'code-block']
                    ]
                },
                placeholder: 'Type your text here...',
                theme: 'snow' // or 'bubble'
            });

            return quill;
        }

        document.addEventListener('livewire:initialized', function () {
            var quill = initQuill('#ticket_content_editor');

            quill.on('text-change', function () {
                Livewire.dispatch('tickets.change.content', [quill.root.innerHTML]);
            });

            Livewire.hook('morph.updated', ({el, component}) => {
                if (el.id == 'ticket_content_editor') {
                    quill = initQuill('#ticket_content_editor')
                }
            });
        });
    </script>
@endpush