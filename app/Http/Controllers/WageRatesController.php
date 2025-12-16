<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\WageRatesDataTable;
use App\Repositories\WageRatesRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WageRatesController extends Controller
{
    public function index(WageRatesDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/wage-rates.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function list(Request $request, WageRatesRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}