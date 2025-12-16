<?php

namespace App\Http\Controllers;

use App\DataTables\VisitsScheduleDataTable;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(VisitsScheduleDataTable $dataTable)
    {
        addVendors(['amcharts', 'amcharts-maps', 'amcharts-stock']);

        if (Auth::user()?->hasRole('tickets') && Auth::user()->roles()->count() == 1){
            return redirect()->route('tickets.index');
        }

        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/dashboards.index', [
            'company' => Auth::user()->activeCompany,
        ]);
    }
}
