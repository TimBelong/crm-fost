<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\EmployeesDataTable;
use App\Enums\EmployeeRoles;
use App\Models\Employees;
use App\Repositories\EmployeesRepository;
use Auth;
use Illuminate\Http\Request;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;

class EmployeesController extends Controller
{
    public function index(EmployeesDataTable $dataTable, EmployeesRepository $employeesRepository)
    {
        $employeesWithoutResidencePermit = $employeesRepository->countCompanyEmployeesWithoutResidencePermit();

        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/employees.list', [
            'company' => Auth::user()->activeCompany,
            'employeesWithoutResidencePermit' => $employeesWithoutResidencePermit,
        ]);
    }
    public function subsupplier(EmployeesDataTable $dataTable, EmployeesRepository $employeesRepository)
    {
        $employeesWithoutResidencePermit = $employeesRepository->countSuppliersWithoutResidencePermit();

        return $dataTable
            ->with([
                       'company' => Auth::user()->activeCompany,
                       'employeeType' => EmployeeRoles::SUBSUPPLIER,
                   ])
            ->render('pages/employees.list', [
                'company' => Auth::user()->activeCompany,
                'employeeType' => 'subsupplier',
                'employeesWithoutResidencePermit' => $employeesWithoutResidencePermit,
            ]);
    }

    public function show(Employees $employee)
    {
        return view('pages.employees.show', compact('employee'));
    }

    public function list(Request $request, EmployeesRepository $employeesRepository)
    {
        $term = $request->get('q', '') ?? '';
        $page = (int)$request->get('page', 1) ?? 1;

        return $employeesRepository->search($term, $page);
    }

    public function create()
    {
        return view('pages.employees.create', [
            'action' => route('files.store'),
            'companyId' => Auth::user()->getActiveCompanyId(),
        ]);
    }

    public function update(Employees $employee): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.employees.update', [
            'action' => route('files.store'),
            'employee' => $employee,
            'companyId' => Auth::user()->getActiveCompanyId(),
        ]);
    }

    public function employeesWithoutResidencePermit(EmployeesDataTable $dataTable, Request $request)
    {
        $employeeType = $request->query('type');

        if ($employeeType === EmployeeRoles::SUBSUPPLIER) {
            return $dataTable
                ->withoutResidencePermit()
                ->with(['employeeType' => EmployeeRoles::SUBSUPPLIER])
                ->render('pages/employees/employees-without-residence-permit-list', [
                    'company' => Auth::user()->activeCompany,
                    'employeeType' => EmployeeRoles::SUBSUPPLIER
                ]);
        }

        return $dataTable
            ->withoutResidencePermit()
            ->render('pages/employees/employees-without-residence-permit-list', [
                'company' => Auth::user()->activeCompany
            ]);
    }
}