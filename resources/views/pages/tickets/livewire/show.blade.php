@php
    use App\Livewire\Forms\TicketForm;
    use App\Models\AuditLogs;use App\Models\Clients;
    use App\Models\Tickets;
@endphp
@php
    /**
     * @var Clients $client
     * @var TicketForm $form
     * @var Tickets $ticket
     * @var AuditLogs[] $logs
     */
@endphp

<div wire:ignore.self>
    <div class="row">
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
                <div class="tab-pane fade {{ $activeTab === 'kt_tab_pane_1' ? 'show active' : '' }}" id="kt_tab_pane_1"
                     role="tabpanel">
                    <div class="row">
                        <div id="ticket-details-block" class="col-lg-8 mb-4">
                            @include('pages/tickets.livewire._partials._ticket-details', ['ticket' => $ticket])
                        </div>
                        <div class="col-lg-4">
                            @if ($this->ticket instanceof Tickets)
                                <div class="card">
                                    <div class="card-body px-2">
                                        <div class="mb-10 mx-2">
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

                <div class="tab-pane fade {{ $activeTab === 'kt_tab_pane_2' ? 'show active' : '' }}" id="kt_tab_pane_2"
                     role="tabpanel">
                    <div class="card px-10 pb-5" id="ticket-attachments-block-ui-target">
                        @include('pages.tickets.livewire._partials.attachments-dz-area')
                    </div>
                </div>

                <div class="tab-pane fade {{ $activeTab === 'kt_tab_pane_3' ? 'show active' : '' }}" id="kt_tab_pane_3"
                     role="tabpanel">
                    <livewire:audit-logs :logs="$logs"></livewire:audit-logs>
                </div>
            </div>
        </div>

    </div>
    <livewire:comments.modal></livewire:comments.modal>
    <livewire:tickets.extend-deadline-modal :ticket="$ticket"></livewire:tickets.extend-deadline-modal>
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:init', function () {
            Livewire.on('success', function () {
                $('#kt_modal_extend_due_date').modal('hide');
            });
        });
    </script>
@endpush

