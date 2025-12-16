<?php

declare(strict_types=1);

namespace App\Http\Controllers\Crm\Tickets;

use App\DataTables\RecurringTicketsDataTable;
use App\Http\Controllers\Controller;
use App\Models\Tickets;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class RecurringController extends Controller
{
    public function index(RecurringTicketsDataTable $dataTable)
    {
        return $dataTable->render('pages.tickets.recurring.list', [
            'closedTickets' => false,
        ]);
    }

    public function create(): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages.tickets.recurring.create');
    }

    public function edit(Tickets $ticket): Factory|\Illuminate\Foundation\Application|View|Application
    {
        return view('pages.tickets.recurring.edit', compact('ticket'));
    }

    public function show(Tickets $ticket): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.tickets.recurring.show', compact('ticket'));
    }
}