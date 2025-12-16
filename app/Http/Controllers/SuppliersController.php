<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\SuppliersDataTable;
use App\Models\Suppliers;
use App\Repositories\SupplierActivitiesRepository;
use App\Repositories\SuppliersRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuppliersController extends Controller
{
    public function index(SuppliersDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/suppliers.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function show(Suppliers $supplier)
    {
        return view('pages.suppliers.show', compact('supplier'));
    }

    public function list(Request $request, SuppliersRepository $supplierRepository)
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $supplierRepository->search($term, (int)$page);
    }

    public function create()
    {
        return view('pages.suppliers.create', [
            'action' => route('files.store'),
            'companyId' => Auth::user()->getActiveCompanyId(),
        ]);
    }

    public function update(Suppliers $supplier): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.suppliers.update', [
            'action' => route('files.store'),
            'supplier' => $supplier,
            'companyId' => Auth::user()->getActiveCompanyId(),
        ]);
    }

    public function activitiesList(Request $request, SupplierActivitiesRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }
}