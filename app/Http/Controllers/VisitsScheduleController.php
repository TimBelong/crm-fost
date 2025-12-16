<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\VisitsScheduleDataTable;
use App\Enums\FileTypes;
use App\Enums\PhotoStatuses;
use App\Enums\VisitsListModes;
use App\Http\Requests\Crm\CalendarEventsRequest;
use App\Http\Requests\Crm\VisitApproveRequest;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\VisitsScheduleRepository;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use setasign\Fpdi\Fpdi;
use Yiisoft\Json\Json;

class VisitsScheduleController extends Controller
{
    public function index(VisitsScheduleDataTable $dataTable)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/visits-schedule.list', [
            'company' => Auth::user()->activeCompany,
        ]);
    }

    public function show(
        VisitsScheduleRepository $visitsScheduleRepository,
        int $visitId
    ): View|\Illuminate\Foundation\Application|Factory|Application {
        $visit = $visitsScheduleRepository->find($visitId);

        if ($visit instanceof VisitsSchedule === false) {
            abort(404, __('Visit not found'));
        }

        $originalVisit = $visit->getParentId() !== null
            ? $visitsScheduleRepository->find($visit->getParentId())
            : $visit;

        $company = Auth::user()->activeCompany;

        $visitOrders = Json::encode(
            $originalVisit->activeOrdersWithParent()->load(
                [
                    'files' => function ($q) {
                        $q->where('type', FileTypes::ORDER_VISIT);
                    },
                ]
            )->map(function (Orders $order) {
                return [
                    'id' => $order->getId(),
                    'visit_photos' => [
                        'before' => $order->getVisitFileUrls(PhotoStatuses::BEFORE),
                        'after' => $order->getVisitFileUrls(PhotoStatuses::AFTER),
                    ],
                    'order_report' => $order->getVisitFileUrls(PhotoStatuses::ORDER_REPORT),
                ];
            })->values()->toArray()
        );

        return view('pages.visits-schedule.show', compact('visit', 'company', 'originalVisit', 'visitOrders'));
    }

    public function approve(
        VisitApproveRequest $request,
        int $visitId,
        VisitsScheduleRepository $visitsScheduleRepository
    ): \Illuminate\Foundation\Application|Response|Application|ResponseFactory {
        $visit = $visitsScheduleRepository->find($visitId);

        $visitsScheduleRepository->approve($visit, $request->isApproved(), $request->getApprovedBy());

        return response(
            [
                'message' => $request->isApproved() ? __('Visit has been approved') : __('Visit has been rejected'),
                'result' => 'success',
            ]
        );
    }

    public function list(Request $request, VisitsScheduleRepository $visitsScheduleRepository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;
        $branchId = $request->get('branch_id') ? (int)$request->get('branch_id') : null;
        $visitsListMode = $request->get('visits_list_mode') ?? VisitsListModes::FUTURE;

        $orderType = $request->get('order_type');

        if ($branchId == null) {
            return [];
        }

        return $visitsScheduleRepository->search($term, (int)$page, $branchId, $orderType, $visitsListMode);
    }

    public function calendar(
        Request $request,
        VisitsScheduleRepository $visitsScheduleRepository
    ): View|\Illuminate\Foundation\Application|Factory|Application {
        addVendors(['fullcalendar']);

        $initialDate = $request->get('date', now()->format('Y-m-d'));
        $visitType = $request->get('visit_type');
        $events = $visitsScheduleRepository->getEvents(dateFrom: now(), visitType: $visitType);

        return view('pages.visits-schedule.calendar', [
            'company' => Auth::user()->activeCompany,
            'initialDate' => $initialDate,
            'events' => $events,
        ]);
    }

    public function getEvents(
        CalendarEventsRequest $request,
        VisitsScheduleRepository $visitsScheduleRepository
    ): string {
        $dateFrom = $request->get('start');
        $dateFrom = $dateFrom ? Carbon::parse($dateFrom) : Carbon::now();

        return $visitsScheduleRepository->getEvents(
            dateFrom:  $dateFrom,
            branchId:  (int)$request->getClientBranchId(),
            visitType: $request->getVisitType(),
            clientId:  (int)$request->getClientId()
        );
    }

    public function exportPdf($visitId, VisitsScheduleRepository $visitsScheduleRepository)
    {
        ini_set('memory_limit', '-1');
        $visit = $visitsScheduleRepository->find($visitId);
        $orders = $visit->orders()->with(['visitFilesBefore', 'visitFilesAfter'])->get();
        $visitFiles = $visit->visitFiles;

        $filename = 'VisitDetails_' . $visit->getId() . '.pdf';

        $pdf = PDF::loadView('pages.visits-schedule.export.visit_details', [
            'visit' => $visit,
            'visitFiles' => $visitFiles,
        ]);

        $newPdfPath = storage_path('app/public/new_document_tmp.pdf');
        file_put_contents($newPdfPath, $pdf->output());

        $fpdi = new FPDI();

        $newPageCount = $fpdi->setSourceFile($newPdfPath);
        for ($page = 1; $page <= $newPageCount; $page++) {
            $templateId = $fpdi->importPage($page);
            $size = $fpdi->getTemplateSize($templateId);
            $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
            $fpdi->useTemplate($templateId);
        }

        /** @var Orders $order */
        foreach ($orders as $order) {
            $orderPdf = PDF::loadView('pages.visits-schedule.export.order', [
                'order' => $order,
            ]);

            $orderNewPdfPath = storage_path('app/public/orderNewPdf' . $order->getId() . '.pdf');
            file_put_contents($orderNewPdfPath, $orderPdf->output());

            $orderPageCount = $fpdi->setSourceFile($orderNewPdfPath);
            for ($orderPage = 1; $orderPage <= $orderPageCount; $orderPage++) {
                $orderTemplateId = $fpdi->importPage($orderPage);
                $orderSize = $fpdi->getTemplateSize($orderTemplateId);
                $fpdi->AddPage($orderSize['orientation'], [$orderSize['width'], $orderSize['height']]);
                $fpdi->useTemplate($orderTemplateId);
            }

            $pageCount = $fpdi->setSourceFile($order->file->getPath());
            $scaleFactor = 0.95;
            for ($page = 1; $page <= $pageCount; $page++) {
                $templateId = $fpdi->importPage($page);
                $size = $fpdi->getTemplateSize($templateId);

                $newWidth = $size['width'] * $scaleFactor;
                $newHeight = $size['height'] * $scaleFactor;

                $x = ($size['width'] - $newWidth) / 2;
                $y = ($size['height'] - $newHeight) / 2;

                $fpdi->AddPage($size['orientation'], [$size['width'], $size['height']]);
                $fpdi->useTemplate($templateId, $x, $y, $newWidth, $newHeight);
            }

            Storage::delete($orderNewPdfPath);
        }

        return response()->make($fpdi->Output('S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }
}