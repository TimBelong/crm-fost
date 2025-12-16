<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\VisitTypesDataTable;
use App\Repositories\VisitTypesRepository;
use Illuminate\Http\Request;

class VisitTypesController extends Controller
{
    public function index(VisitTypesDataTable $dataTable)
    {
        return $dataTable->render('pages.visit-types.list');
    }

    public function list(Request $request, VisitTypesRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}

