<?php

namespace App\Http\Controllers;

use App\DataTables\ClientsDataTable;
use App\DataTables\ServicesDataTable;
use App\Models\ClientBranches;
use App\Models\Clients;
use App\Repositories\ClientsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientBranchesController extends Controller
{
    public function index(ClientsDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/clients.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function services(ServicesDataTable $dataTable, Clients $client)
    {
        return $dataTable->with(['client' => $client])->render('pages/clients/branches.list', compact('client'));
    }

    public function update(ClientBranches $branch)
    {
        return view('pages/clients/branches.update', compact('branch'));
    }

    public function list(Request $request, ClientsRepository $clientRepository, string $q = '')
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $clientRepository->search($term, $page);
    }

    public function missingCoordinates(Request $request)
    {
        $branchesJson = $request->get('branches');
        $branches = json_decode(urldecode($branchesJson), true) ?? [];

        return view('pages.clients.branches.client_branches_coordinates_missing', compact('branches'));
    }
}