@php
    use Diglactic\Breadcrumbs\Breadcrumbs;
    use App\Models\VisitsSchedule;
    use Illuminate\Support\Facades\Auth;

    /**
     *   @var VisitsSchedule $visit;
     */
@endphp
<x-default-layout>

    @section('title')
        {{ __('Visits Calendar') }}
    @endsection

    @section('breadcrumbs')
        {{ Breadcrumbs::render('visits-schedule.calendar') }}
    @endsection

    <livewire:visits-schedule.search-visits></livewire:visits-schedule.search-visits>

    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add supplier-->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#kt_modal_add_visit">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add Visit') }}
                    </button>
                    <!--end::Add supplier-->
                </div>
                <!--end::Toolbar-->
                <livewire:visits-schedule.add-visit-modal :company="$company"></livewire:visits-schedule.add-visit-modal>
                <livewire:visits-schedule.update-visit-modal :company="$company"></livewire:visits-schedule.update-visit-modal>
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body py-4">
            <div id="kt_docs_fullcalendar_selectable" class="visits-calendar"></div>
        </div>
        <!--end::Card body-->
    </div>

    @push('scripts')
        <script>
            "use strict";
            $(document).ready(function ($) {
                $(document).on('click', '[data-bs-toggle="tab"]', function (event) {
                    var activeTabId = $(this).attr('data-bs-target');
                    history.pushState(null, null, activeTabId);
                });
            });

            var KTGeneralFullCalendarSelectDemos = function () {
                var exampleSelect = function () {
                    var calendarEl = document.getElementById('kt_docs_fullcalendar_selectable');

                    function formatEventContent(event) {
                        return `
                            <div class="event-content">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="event-title">${event.title}</div>
                                    <div class="event-status ${event.extendedProps.status}">${event.extendedProps.status_label}</div>
                                </div>
                            </div>
                        `;
                    }

                    function formatTooltipContent(event) {
                        return `
                            <div class="tooltip-content">
                                <div class="tooltip-title">${event.title}</div>
                                <div class="tooltip-status">
                                    <i class="bi bi-flag"></i>
                                    <span>{{ __('Type') }}:</span>
                                    <div class="event-status ${event.extendedProps.status}">${event.extendedProps.status_label}</div>
                                </div>
                                <div class="tooltip-orders">
                                    <i class="bi bi-tools"></i>
                                    <span>{{ __('Orders') }}:</span>
                                    <div class="badge badge-light-primary">${event.extendedProps.orders_count}</div>
                                </div>
                            </div>
                        `;
                    }

                    function getCalendarEvents(date, branchId = null) {

                        let searchParams = new URLSearchParams(window.location.search);
                        let data = parseQueryString(searchParams.toString());
                        data.start = date;

                        if ($('#visit_type_select').val()) {
                            data.visit_type = $('#visit_type_select').val();
                        }

                        $.ajax({
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            url: '{{ route('visits-schedule.calendar.events') }}',
                            data: data,
                            success: function (response) {
                                calendar.setOption('events', JSON.parse(response));
                                calendar.render();
                            }
                        });

                        return;
                    }
                    var calendar = new FullCalendar.Calendar(calendarEl, {
                        headerToolbar: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'dayGridMonth,dayGridWeek,dayGridDay'
                        },
                        locale: '{{ app()->getLocale() }}',
                        firstDay: 1,
                        initialDate: '{{ $initialDate }}',
                        navLinks: true,
                        selectable: true,
                        selectMirror: true,
                        displayEventTime: false,
                        height: 'auto',
                        dayMaxEvents: 3,

                        eventClick: function (arg) {
                            arg.jsEvent.stopPropagation();
                            var visitId = arg.event.extendedProps.visit_id;
                            var url = `{{ url('visits-schedule/show') }}/${visitId}`;
                            window.open(url);
                        },

                        editable: false,
                        eventContent: function(arg) {
                            return { html: formatEventContent(arg.event) };
                        },
                        events: {!! $events !!}.map(event => ({
                            ...event,
                            backgroundColor: event.backgroundColor || '#E1E3EA',
                            borderColor: event.backgroundColor || '#E1E3EA',
                            textColor: '#3F4254'
                        })),
                        eventDidMount: function(info) {
                            $(info.el).attr('title', '');
                            $(info.el).tooltip({
                                placement: 'top',
                                trigger: 'hover',
                                container: 'body',
                                html: true,
                                title: formatTooltipContent(info.event),
                                template: '<div class="tooltip" role="tooltip"><div class="tooltip-inner"></div></div>'
                            });
                        },
                        moreLinkContent: function(args) {
                            return '+ ' + args.num + ' ' + '{{ __("more") }}';
                        }
                    });

                    calendar.render();

                    function addClickEventToDayCells() {
                        let dayCells = document.querySelectorAll('.fc-daygrid-day');
                        dayCells.forEach(function(cell) {
                            cell.addEventListener('click', function(e) {
                                // Проверяем, что клик был не по событию (по любому элементу события)
                                if (!$(e.target).closest('.fc-event').length && 
                                    !$(e.target).hasClass('fc-more-link') && 
                                    !$(e.target).hasClass('fc-daygrid-day-number')){
                                    
                                    let date = cell.getAttribute('data-date');

                                    let eventsForDay = calendar.getEvents().filter(function(event) {
                                        return event.startStr.startsWith(date);
                                    });

                                    let modal = new bootstrap.Modal(document.getElementById('kt_modal_add_visit'));
                                    modal.show();
                                    Livewire.dispatch('visit.change.visit_date', [date]);
                                }
                            });
                        });
                    }

                    @if(Auth::user()->hasAnyRole(['administrator', 'superadmin']))
                        calendar.on('datesSet', function() {
                            addClickEventToDayCells();
                        });

                        addClickEventToDayCells();
                    @endif


                    $('body').on('click', 'button.fc-prev-button', function (e) {
                        e.preventDefault();
                        getCalendarEvents(calendar.getCurrentData().currentDate.toISOString());
                    });

                    $('body').on('click', 'button.fc-next-button', function (e) {
                        e.preventDefault();
                        getCalendarEvents(calendar.getCurrentData().currentDate.toISOString());
                    });

                    $('.fc-today-button').on('click', function (e) {
                        e.preventDefault();
                        getCalendarEvents(calendar.getCurrentData().currentDate.toISOString());
                    });

                    document.addEventListener('livewire:init', function () {
                        Livewire.on('success', function () {
                            $('#kt_modal_add_visit').modal('hide');
                            $('#kt_modal_update_visit').modal('hide');
                            calendar.refetchEvents();
                        });
                    });

                    const modal = document.querySelector('#kt_modal_update_visit');
                    modal.addEventListener('show.bs.modal', (e) => {
                        Livewire.dispatch('modal.update.visit', [e.relatedTarget.getAttribute('data-visit-id'), {{ $company->getId() }}]);
                    });

                    const addModal = document.querySelector('#kt_modal_add_visit');
                    addModal.addEventListener('show.bs.modal', (e) => {
                        Livewire.dispatch('modal.add.visit', [{{ $company->getId() }}]);
                    });

                    $('#dt-search-button').on('click', function () {
                        let value = $('body #search_client_branch_select').val();
                        getCalendarEvents(calendar.getCurrentData().currentDate.toISOString(), value);
                    });

                    Livewire.on('visit.search', () => {
                        setTimeout(function() {
                            getCalendarEvents(calendar.getCurrentData().currentDate.toISOString());
                        }, 20);
                    });

                    $('#submit-calendar-event').on('click', function () {
                        setTimeout(function() {
                            getCalendarEvents(calendar.getCurrentData().currentDate.toISOString());
                        }, 20);
                    });
                }

                return {
                    init: function () {
                        exampleSelect();
                    }
                };

            }();

            KTUtil.onDOMContentLoaded(function () {
                KTGeneralFullCalendarSelectDemos.init();
            });
        </script>
    @endpush

</x-default-layout>
