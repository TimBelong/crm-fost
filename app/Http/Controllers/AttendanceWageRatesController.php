<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\AttendanceWageRatesDataTable;
use App\Repositories\AttendanceWageRatesRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceWageRatesController extends Controller
{
    public function index(AttendanceWageRatesDataTable $dataTable): mixed
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/attendance-wage-rates.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function list(Request $request, AttendanceWageRatesRepository $repository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;

        return $repository->search($term, $page);
    }

    public function employeeRates(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.employees.employee-rates');
    }
}

