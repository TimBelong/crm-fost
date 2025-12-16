<?php

namespace App\Http\Controllers;

use App\DataTables\ClientBranchesDataTable;
use App\DataTables\ClientsDataTable;
use App\DataTables\ServicesDataTable;
use App\Models\Clients;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\ClientsRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientsController extends Controller
{
    public function index(ClientsDataTable $dataTable, ClientBranchesRepository $clientBranchesRepository)
    {
        $branchesWithOutCoordinates = $clientBranchesRepository->countBranchesWithoutCoordinates();

        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/clients.list', [
            'company' => Auth::user()->activeCompany,
            'branchesWithOutCoordinates' => $branchesWithOutCoordinates,
        ]);
    }

    public function services(ServicesDataTable $dataTable, Clients $client)
    {
        return $dataTable->with(['client' => $client])->render('pages/clients/services.list', compact('client'));
    }

    public function branches(ClientBranchesDataTable $dataTable, Clients $client)
    {
        return $dataTable->with(['client' => $client])->render('pages/clients/branches.list', compact('client'));
    }

    public function branchesWithoutCoordinates(ClientBranchesDataTable $dataTable, ?Clients $client = null)
    {
        return ($client ? $dataTable->with(['client' => $client]) : $dataTable)->withoutCoordinates()
            ->render('pages/clients/branches/without-coordinates', compact('client'));
    }

    public function branchesList(Request $request, ClientBranchesRepository $clientBranchesRepository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;
        $clientId = $request->get('client_id');

        return $clientBranchesRepository->search($term, $page, $clientId);
    }

    public function show(Clients $client)
    {
        return view('pages.clients.show', compact('client'));
    }

    public function list(Request $request, ClientsRepository $clientRepository)
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $clientRepository->search($term, $page);
    }

    public function update(Clients $client)
    {
        return view('pages/clients/update', compact('client'));
    }
}