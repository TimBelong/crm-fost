<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\DataObjects\OrderCreateDto;
use App\Enums\OrderStatuses;
use App\Enums\OrderTypes;
use App\Enums\VisitTypes;
use App\Exceptions\Services\NotExistsServiceException;
use App\Exceptions\Services\WrongParamsServiceException;
use App\Filters\VisitsScheduleFilters;
use App\Http\Requests\Api\Visits\CreateRequest;
use App\Http\Requests\Api\Visits\CreateVisitOrderRequest;
use App\Http\Requests\Api\Visits\VisitOrderRequest;
use App\Http\Resources\VisitResource;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Repositories\EmployeesRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Services\OrdersService;
use App\Services\VisitsService;
use Auth;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Throwable;

class VisitsController extends BaseController
{
    public function __construct(
        protected VisitsScheduleRepository $visitsScheduleRepository,
        protected OrdersRepository $ordersRepository
    ) {
    }

    public function list(
        VisitsScheduleFilters $filters,
        VisitsScheduleRepository $visitsScheduleRepository,
    ): JsonResponse|AnonymousResourceCollection {
        $res = $visitsScheduleRepository->filteredAll($filters);

        return $this->successCollection($res, VisitResource::class);
    }

    public function getVisit(
        VisitsScheduleRepository $visitsScheduleRepository,
        $id = null
    ): JsonResponse {
        $visit = $visitsScheduleRepository->find($id);
        if ($visit instanceof VisitsSchedule === false) {
            return $this->error(404, __('Visit not found'));
        }

        return $this->success(new VisitResource($visit));
    }

    public function store(
        CreateRequest $request,
        VisitsService $visitsService,
        EmployeesRepository $employeesRepository
    ): JsonResponse {
        try {
            if ($request->getDate() !== null) {
                $date = Carbon::make(date('Y-m-d H:i:s', $request->getDate()));
            } else {
                $date = Carbon::now();
            }

            $visit = $visitsService->create(
                $request->getBranchId(),
                $request->getVisitType(),
                $employeesRepository->findByAuthUser()->getId(),
                $date,
            );
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }

        $visitResource = new VisitResource($visit);

        return $this->success($visitResource);
    }

    public function getTypes(): JsonResponse
    {
        return $this->success(VisitTypes::selectListData());
    }

    public function order(
        VisitOrderRequest $request,
    ): JsonResponse {
        try {
            $visit = $this->visitsScheduleRepository->find($request->getVisitId());
            $order = $this->ordersRepository->find($request->getOrderId());

            if ($visit instanceof VisitsSchedule === false) {
                return $this->error(404, __('Visit not found'));
            } elseif ($order instanceof Orders === false) {
                return $this->error(404, __('Order not found'));
            } elseif ($visit->getType() !== $order->getType()) {
                return $this->error(400, __('Order type does not match visit type'));
            }

            $this->visitsScheduleRepository->addOrder(
                visitId: $request->getVisitId(),
                orderId: $request->getOrderId()
            );
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }

        return $this->success(new VisitResource($visit));
    }

    public function createOrder(
        OrdersService $ordersService,
        CreateVisitOrderRequest $request,
    ): JsonResponse {
        try {
            $visit = $this->visitsScheduleRepository->find($request->getVisitId());

            $dto = new OrderCreateDto(
                companyId:      Auth::user()->getActiveCompanyId(),
                orderNumber:    generateOrderInternalNumber(),
                clientBranchId: $visit->getClientBranchId(),
                untilDate:      Carbon::now()->format('Y-m-d H:i:s'),
                type:           $request->getType(),
                status:         OrderStatuses::DONE,
                internalNumber: generateOrderInternalNumber()
            );

            $order = $ordersService->createOrder($dto->toArray());

            if ($visit instanceof VisitsSchedule === false) {
                return $this->error(404, __('Visit not found'));
            } elseif ($order instanceof Orders === false) {
                return $this->error(404, __('Order not found'));
            } elseif ($visit->getType() !== $order->getType() && $order->getType() !== OrderTypes::WAREHOUSE) {
                return $this->error(400, __('Order type does not match visit type'));
            }

            $this->visitsScheduleRepository->addOrder(
                visitId: $visit->getId(),
                orderId: $order->getId()
            );
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }

        $visit->refresh();

        return $this->success(new VisitResource($visit));
    }
}