<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Exceptions\Services\NotExistsServiceException;
use App\Exceptions\Services\WrongParamsServiceException;
use App\Filters\Api\OrderFilters;
use App\Http\Requests\Api\Orders\AddMaterialRequest;
use App\Http\Requests\Api\Orders\UpdateRequest;
use App\Http\Requests\Api\Orders\WorkTimeRequest;
use App\Http\Requests\Orders\CreateRequest;
use App\Http\Resources\OrderResource;
use App\Models\Orders;
use App\Repositories\OrdersRepository;
use App\Services\OrdersService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Sentry;
use Throwable;

class OrdersController extends BaseController
{
    public function __construct(
        protected OrdersRepository $ordersRepository,
        protected OrdersService $ordersService
    ) {
    }

    public function list(
        OrderFilters $filters,
        OrdersRepository $ordersRepository
    ): JsonResponse|AnonymousResourceCollection {
        return $this->successCollection($ordersRepository->filteredAll($filters), OrderResource::class);
    }

    public function view(Orders $order): JsonResponse
    {
        return $this->success(new OrderResource($order));
    }

    public function update(UpdateRequest $request, Orders $order)
    {
        $order->update(
            [
                'status' => $request->getStatus(),
            ]
        );

        return $this->success(new OrderResource($order));
    }

    public function updateWorkStatus(UpdateRequest $request, Orders $order): JsonResponse
    {
        try {
            $updatedOrder = $this->ordersService->updateWorkStatus(
                order:      $order,
                workStatus: $request->getWorkStatus()
            );
        } catch (Throwable $e) {
            Sentry::captureException($e);

            return $this->error(500, $e->getMessage());
        }

        return $this->success(new OrderResource($updatedOrder));
    }

    public function updateWorkTime(WorkTimeRequest $request, Orders $order): JsonResponse
    {
        try {
            if ($request->getStartTime() !== null) {
                $startTime = Carbon::createFromTimestamp($request->getStartTime());
                $order->update(
                    [
                        'work_start_time' => $startTime,
                    ]
                );
            }

            if ($request->getEndTime() !== null) {
                $endTime = Carbon::createFromTimestamp($request->getEndTime());
                $order->update(
                    [
                        'work_end_time' => $endTime,
                    ]
                );
            }

            $order->update(
                [
                    'workers_quantity' => $request->getWorkersQty(),
                ]
            );

            return $this->success(new OrderResource($order));
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }
    }

    public function addMaterial(AddMaterialRequest $request, OrdersService $service, int $orderId): JsonResponse
    {
        try {
            $order = $service->addMaterial(
                orderId:    $orderId,
                materialId: $request->getMaterialId(),
                quantity:   $request->getQty(),
                note:       $request->getNote()
            );

            return $this->success(new OrderResource($order));
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        }
    }

    public function removeMaterial(OrdersService $service, int $orderId, int $materialId): JsonResponse
    {
        try {
            $order = $service->removeMaterial(
                orderId: $orderId,
                pivotId: $materialId,
            );

            return $this->success(new OrderResource($order));
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        }
    }

    public function store(
        CreateRequest $request,
        OrdersService $ordersService
    ): JsonResponse {
        try {
            $orderParams = [
                'company_id' => $request->getCompanyId(),
                'order_number' => $request->getOrderNumber(),
                'type' => $request->getType(),
                'client_branch_id' => $request->getClientBranchId(),
                'until_date' => $request->getUntilDate(),
                'note' => $request->getNote(),
                'hmg' => $request->getHmg(),
                'run' => $request->getRun(),
                'delayed_fault' => $request->getDelayedFault(),
                'status' => $request->getStatus(),
                'work_status' => $request->getWorkStatus(),
            ];

            $order = $ordersService->createOrder($orderParams);

            $orderResource = new OrderResource($order);

            return $this->success($orderResource);
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        } catch (Throwable $e) {
            return $this->error(500, 'Internal server error');
        }
    }
}