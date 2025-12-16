<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\MaterialsDataTable;
use App\Repositories\MaterialsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaterialsController extends Controller
{
    public function index(MaterialsDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/materials.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function list(Request $request, MaterialsRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, (int)$page);
    }
}