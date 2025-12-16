<?php

namespace App\Http\Controllers;

use App\DataTables\ServicesDataTable;
use App\Repositories\ServicesRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServicesController extends Controller
{
    public function index(ServicesDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/services.list',[
            'company' => Auth::user()->activeCompany
        ]);
    }

    public function list(Request $request, ServicesRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}