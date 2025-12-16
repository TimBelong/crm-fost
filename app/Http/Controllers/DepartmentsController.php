<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\DepartmentsDataTable;
use App\Repositories\DepartmentsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentsController extends Controller
{
    public function index(DepartmentsDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/departments.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function list(Request $request, DepartmentsRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}