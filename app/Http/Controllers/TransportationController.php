<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\TransportationDataTable;
use App\Repositories\TransportationRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransportationController extends Controller
{
    public function index(TransportationDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/transportation.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function list(Request $request, TransportationRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}