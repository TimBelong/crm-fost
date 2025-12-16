<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\DataTables\OrdersDataTable;
use App\Enums\OrderTypes;
use App\Exports\OrdersExport;
use App\Filters\OrdersExportFilters;
use App\Models\Orders;
use App\Repositories\OrdersRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class OrdersController extends Controller
{
    public function index(OrdersDataTable $dataTable, OrdersRepository $ordersRepository)
    {
        return $dataTable->with(['company' => Auth::user()->activeCompany])->render('pages/orders.list', [
            'company' => Auth::user()->activeCompany,
            'dataTable' => $dataTable,
            'orderType' => 'all',
        ]);
    }

    public function cumulativeOrders(OrdersDataTable $dataTable, OrdersRepository $ordersRepository)
    {
        return $dataTable
            ->with(
                [
                    'company' => Auth::user()->activeCompany,
                    'orderType' => OrderTypes::CUMULATIVE,
                ]
            )
            ->render('pages/orders.list', [
                'company' => Auth::user()->activeCompany,
                'orderType' => OrderTypes::CUMULATIVE,
            ]);
    }

    public function regularOrders(OrdersDataTable $dataTable, OrdersRepository $ordersRepository)
    {
        return $dataTable
            ->with(
                [
                    'company' => Auth::user()->activeCompany,
                    'orderType' => OrderTypes::REGULAR,
                ]
            )
            ->render('pages/orders.list', [
                'company' => Auth::user()->activeCompany,
                'orderType' => OrderTypes::REGULAR,
            ]);
    }

    public function accidentOrders(OrdersDataTable $dataTable, OrdersRepository $ordersRepository)
    {
        return $dataTable
            ->with(
                [
                    'company' => Auth::user()->activeCompany,
                    'orderType' => OrderTypes::ACCIDENT,
                ]
            )
            ->render('pages/orders.list', [
                'company' => Auth::user()->activeCompany,
                'orderType' => OrderTypes::ACCIDENT,
            ]);
    }

    public function show(Orders $order): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.orders.show', compact('order'));
    }

    public function showFiles(Orders $order): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.orders.files', compact('order'));
    }

    public function create(string $type): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.orders.create', [
            'action' => route('files.store'),
            'orderType' => $type,
        ]);
    }

    public function update(Orders $order): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages.orders.update', [
            'action' => route('files.store'),
            'order' => $order,
        ]);
    }

    public function export(OrdersExportFilters $filters): BinaryFileResponse
    {
        return Excel::download(new OrdersExport($filters), 'orders_hotline.xlsx');
    }

    public function updateDph(Request $request, OrdersRepository $orderRepository): JsonResponse
    {
        try {
            $order = $orderRepository->find($request->get('id'));

            if ($order instanceof Orders === false) {
                return response()->json(['success' => false, 'message' => __('Order not found')]);
            }

            $order->setDph($request->get('dph'));
            $order->save();

            return response()->json(['success' => true, 'message' => __('Dph updated')]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function updateRowOrder(Request $request, OrdersRepository $orderRepository): JsonResponse
    {
        try {
            $order = $orderRepository->find($request->get('id'));

            if ($order instanceof Orders === false) {
                return response()->json(['success' => false, 'message' => __('Order not found')]);
            }

            $order->setOrder($request->get('row_order'));
            $order->save();

            return response()->json(['success' => true, 'message' => __('Row order updated')]);
        } catch (Throwable $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function list(Request $request, OrdersRepository $orderRepository): array
    {
        $term = $request->get('q', '') ?? '';
        $page = $request->get('page', 1) ?? 1;
        $branchId = $request->get('branch_id') ? (int)$request->get('branch_id') : null;
        $visitType = $request->get('visit_type');

        return $orderRepository->search($term, (int)$page, $branchId, $visitType);
    }

    public function ordersWithoutNotificationMail(
        OrdersDataTable $dataTable,
        Request $request
    ) {
        $orderType = $request->query('type', 'all');

        $dataTable = $dataTable->withoutNotificationMail()->createdAfter(Carbon::parse('2025-04-01')->startOfDay());

        return $dataTable->render('pages/orders/orders-without-notification-mail-list', [
            'company' => Auth::user()->activeCompany,
            'orderType' => $orderType,
        ]);
    }
}