<?php

namespace App\Http\Controllers;

use App\DataTables\ClosedTicketsDataTable;
use App\DataTables\TicketsDataTable;
use App\Enums\TicketStatuses;
use App\Http\Requests\Crm\CalendarTicketsRequest;
use App\Models\Notifications;
use App\Models\Tickets;
use App\Repositories\EmployeesRepository;
use App\Repositories\TicketsRepository;
use App\Services\NotificationsService;
use App\Services\TicketsService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class TicketsController extends Controller
{
    public function index(TicketsDataTable $dataTable)
    {
        return $dataTable->render('pages.tickets.list', [
            'closedTickets' => false,
            'title' => __('Tickets'),
        ]);
    }

    public function closed(ClosedTicketsDataTable $dataTable)
    {
        return $dataTable->with(['ticketStatus' => TicketStatuses::CLOSED])->render('pages.tickets.list', [
            'closedTickets' => true,
            'title' => __('Closed tickets'),
        ]);
    }

    public function assigneesList(Request $request, EmployeesRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }

    public function create()
    {
        return view('pages.tickets.create');
    }

    public function edit(Tickets $ticket)
    {
        return view('pages.tickets.edit', compact('ticket'));
    }

    public function getEvents(
        CalendarTicketsRequest $request,
        TicketsRepository $ticketsRepository
    ): string {
        return $ticketsRepository->getEvents(
            dateFrom:     $request->getStart() ? Carbon::parse($request->getStart()) : Carbon::now(),
            companyId:    (int)$request->getCompanyId(),
            supervisorId: (int)$request->getSupervisorId(),
            assigneeId:   (int)$request->getAssigneeId(),
            departmentId: (int)$request->getDepartmentId(),
            creatorId:    (int)$request->getCreatorId(),
            status:       (string)$request->getStatus()
        );
    }

    public function calendar(
        CalendarTicketsRequest $request,
        TicketsRepository $ticketsRepository
    ): View|\Illuminate\Foundation\Application|Factory|Application {
        addVendors(['fullcalendar']);

        $initialDate = $request->getStart() ? Carbon::parse($request->getStart()) : Carbon::now();
        $events = $ticketsRepository->getEvents(
            dateFrom:     $initialDate,
            companyId:    (int)$request->getCompanyId(),
            supervisorId: (int)$request->getSupervisorId(),
            assigneeId:   (int)$request->getAssigneeId(),
            departmentId: (int)$request->getDepartmentId(),
            creatorId:    (int)$request->getCreatorId(),
            status:       (string)$request->getStatus()
        );

        return view('pages.tickets.calendar', [
            'company' => Auth::user()->activeCompany,
            'initialDate' => $initialDate->format('Y-m-d'),
            'events' => $events,
        ]);
    }

    public function show(Tickets $ticket): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.tickets.show', compact('ticket'));
    }

    public function approveDeadline(
        TicketsService $ticketsService,
        Notifications $notification,
    ): Application|Factory|View|\Illuminate\Foundation\Application {
        try {
            $ticket = $ticketsService->deadlineExtensionApprove($notification);

            return view('pages.tickets.categories.emails.ticket-deadline-approved', [
                'ticket' => $ticket,
                'due_date' => $ticket->getDueDate()->tz(config('app.timezone_display'))->format('d.m.Y H:i'),
            ]);
        } catch (Throwable) {
            abort(404, 'Notification not found');
        }
    }

    public function declineDeadline(
        NotificationsService $notificationsService,
        Notifications $notification
    ): Application|Factory|\Illuminate\Foundation\Application|View {
        try {
            $notificationsService->deadlineExtensionDecline($notification);

            return view('pages.tickets.categories.emails.ticket-deadline-declined', [
                'ticket' => $notification->ticket,
            ]);
        } catch (Throwable) {
            abort(404, 'Notification not found');
        }
    }

    public function list(Request $request, TicketsRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}