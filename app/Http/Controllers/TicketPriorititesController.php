<?php

namespace App\Http\Controllers;

use App\DataTables\TicketPrioritiesDataTable;
use App\Repositories\TicketPrioritiesRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketPriorititesController extends Controller
{
    public function index(TicketPrioritiesDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/tickets/priorities.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function list(Request $request, TicketPrioritiesRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}