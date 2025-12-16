@php
    use Diglactic\Breadcrumbs\Breadcrumbs;
    use App\Models\Tickets;
    use Illuminate\Support\Facades\Auth;

    /**
     *   @var Tickets $ticket;
     */
@endphp
<x-default-layout>

    @section('title')
        {{ __('Tickets calendar') }}
    @endsection

        @section('breadcrumbs')
            {{ Breadcrumbs::render('tickets.calendar') }}
        @endsection

        <livewire:tickets.tickets-stats></livewire:tickets.tickets-stats>

        <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0 pt-6">
            <!--begin::Card title-->
            <div class="card-title">
                {{__('Tickets calendar')}}
            </div>
            <!--begin::Card title-->

            <!--begin::Card toolbar-->
            <div class="card-toolbar">
                <!--begin::Toolbar-->
                <div class="d-flex justify-content-end" data-kt-user-table-toolbar="base">
                    <!--begin::Add ticket-->
                    <a href="{{ route('tickets.create') }}" class="btn btn-sm btn-primary">
                        {!! getIcon('plus', 'fs-2', '', 'i') !!}
                        {{ __('Add ticket') }}
                    </a>
                    <!--end::Add ticket-->
                </div>
                <!--end::Toolbar-->
            </div>
            <!--end::Card toolbar-->
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body py-4">
            <div id="kt_docs_fullcalendar_selectable" class="tickets-calendar"></div>
        </div>
    </div>

    @push('scripts')
        <script>
            "use strict";

            var KTGeneralFullCalendarSelectDemos = function () {
                var exampleSelect = function () {
                    var calendarEl = document.getElementById('kt_docs_fullcalendar_selectable');
                    function getCalendarEvents(date, branchId = null) {
                        let searchParams = new URLSearchParams(window.location.search);
                        let data = parseQueryString(searchParams.toString());
                        data.start = date;

                        $.ajax({
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            url: '{{ route('tickets.calendar.events') }}',
                            data: data,
                            success: function (response) {
                                let events = JSON.parse(response);
                                events = events.map(event => {
                                    return {
                                        ...event,
                                        title: formatEventContent(event)
                                    };
                                });
                                calendar.setOption('events', events);
                                calendar.render();
                            }
                        });
                    }

                    function formatEventContent(event) {
                        return `
                            <div class="event-content">
                                <div class="event-title">${event.extendedProps.title}</div>
                                <div class="event-status ${event.extendedProps.status}">${event.extendedProps.status_label}</div>
                            </div>
                        `;
                    }

                    function formatTooltipContent(event) {
                        return `
                            <div class="tooltip-content">
                                <div class="tooltip-title">${event.extendedProps.title}</div>
                                <div class="tooltip-status">
                                    <i class="bi bi-flag"></i>
                                    <span>{{ __('Status') }}:</span>
                                    <div class="event-status ${event.extendedProps.status}">${event.extendedProps.status_label}</div>
                                </div>
                                <div class="tooltip-supervisor">
                                    <i class="bi bi-person"></i>
                                    <span>{{ __('Supervisor') }}:</span>
                                    ${event.extendedProps.supervisor_name || '{{ __("No supervisor") }}'}
                                </div>
                                <div class="tooltip-assignees">
                                    <i class="bi bi-people"></i>
                                    <span>{{ __('Assignees') }}:</span>
                                    ${event.extendedProps.assignees_list || '{{ __("No assignees") }}'}
                                </div>
                            </div>
                        `;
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
                        eventClick: function (arg) {
                            var ticketId = arg.event.extendedProps.ticket_id;
                            var url = `{{ url('tickets/edit') }}/${ticketId}`;
                            location.href = url;
                        },
                        editable: false,
                        dayMaxEvents: true,
                        eventContent: function(arg) {
                            return { html: formatEventContent(arg.event) };
                        },
                        events: {!! $events !!}.map(event => ({
                            start: event.start,
                            backgroundColor: event.backgroundColor,
                            extendedProps: {
                                ticket_id: event.ticket_id,
                                title: event.title,
                                status: event.status,
                                status_label: event.status_label,
                                supervisor_name: event.supervisor_name,
                                assignees_list: event.assignees_list
                            }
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
                        }
                    });

                    calendar.render();

                    function addClickEventToDayCells() {
                        let dayCells = document.querySelectorAll('.fc-daygrid-day');
                        dayCells.forEach(function(cell) {
                            cell.addEventListener('click', function(e) {
                                if ($(e.target).hasClass('fc-event-title') === false && 
                                    $(e.target).hasClass('fc-more-link') === false && 
                                    $(e.target).hasClass('fc-daygrid-day-number') === false) {
                                    let date = cell.getAttribute('data-date');
                                    let eventsForDay = calendar.getEvents().filter(function(event) {
                                        return event.startStr.startsWith(date);
                                    });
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

                    Livewire.on('tickets.stats.search', () => {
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
