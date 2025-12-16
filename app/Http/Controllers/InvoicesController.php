<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\InvoicesDataTable;
use App\Models\Invoices;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class InvoicesController extends Controller
{
    public function index(InvoicesDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/invoices.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function create()
    {
        return view('pages.invoices.create');
    }

    public function update(Invoices $invoice): View|\Illuminate\Foundation\Application|Factory|Application
    {
        // Force fresh load with all relations to ensure we get all columns
        $invoice = Invoices::with([
            'items.visitDate',
            'items.transportation',
            'items.wageRates',
            'orders',
            'materials',
            'branch',
        ])->findOrFail($invoice->getId());

        return view('pages.invoices.update', [
            'action' => route('files.store'),
            'invoice' => $invoice,
        ]);
    }

    public function exportPdf(Invoices $invoice): BinaryFileResponse|Response
    {
        $filename = 'invoice-' . $invoice->getId() . '.pdf';
        $tempPath = storage_path('app/temp/' . $filename);

        if (!file_exists($tempPath)) {
            return response('PDF file not found', 404);
        }

        return response()->download($tempPath, $filename, [
            'Content-Type' => 'application/pdf',
        ])->deleteFileAfterSend(true);
    }

    public function employeeRates(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        // TODO: Implement employee rates
        return view('pages.invoice-system.employee-rates');
    }
}