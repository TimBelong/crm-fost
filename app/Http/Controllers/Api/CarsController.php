<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\CarStatuses;
use App\Exceptions\Services\NotExistsServiceException;
use App\Http\Requests\Api\Cars\ListRequest;
use App\Http\Requests\Api\Cars\UpdateRequest;
use App\Http\Resources\CarResource;
use App\Http\Resources\CarsResource;
use App\Models\ClientBranches;
use App\Models\VisitsSchedule;
use App\Repositories\CarsRepository;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Services\CarService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Sentry;

class CarsController extends BaseController
{
    public function __construct(
        protected ClientBranchesRepository $branchesRepository,
        protected OrdersRepository $ordersRepository,
        protected VisitsScheduleRepository $visitsScheduleRepository,
        protected CarsRepository $carsRepository
    ) {
    }

    public function index(ListRequest $request): JsonResponse
    {
        $cars = $this->carsRepository->all(
            $request->getSpz(),
            $request->getControlDateFrom(),
            $request->getControlDateTo(),
        );

        return $this->success(new CarsResource($cars));
    }

    public function update(
        UpdateRequest $request,
        CarService $carService
    ): JsonResponse {
        try {
            $branch = null;

            $car = $carService->update(
                $request->getNumber(),
                $request->getLat(),
                $request->getLng(),
            );

            if ($request->getLat() !== null && $request->getLng() !== null) {
                $branch = $this->branchesRepository->findBranchByCoordinates($request->getLat(), $request->getLng());
            }

            $employee = Auth::user()->employee;

            Sentry::captureMessage(
                $employee?->getFullName() . ': ' . $employee?->getPin() . ', Car updated: ' . $car->getNumber()
                . ', ' . $request->getLat() . ',' . $request->getLng(),
                Sentry\Severity::info()
            );
        } catch (NotExistsServiceException) {
            return $this->error(404, __('Car not found'));
        }

        $carResource = new CarResource($car);

        if ($branch instanceof ClientBranches) {
            $carResource->withBranch($branch);

            if ($request->getDate() !== null) {
                $date = Carbon::make(date('Y-m-d', $request->getDate()));
            } else {
                $date = Carbon::now();
            }

            $car->setStatus(CarStatuses::ARRIVED);
            $car->save();

            $visit = $this->visitsScheduleRepository->getVisitByBranchId($branch->getId(), $date, Auth::user());

            if ($visit instanceof VisitsSchedule) {
                $carResource->withVisit($visit);
                $carResource->withOrders($visit->activeOrdersWithParent());
            }
        } else {
            $car->setStatus(CarStatuses::ON_THE_WAY);
            $car->save();
        }

        return $this->success($carResource);
    }
}