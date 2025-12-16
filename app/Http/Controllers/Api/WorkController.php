<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Exceptions\Services\NotExistsServiceException;
use App\Exceptions\Services\WrongParamsServiceException;
use App\Http\Requests\Api\Cars\UpdateRequest;
use App\Http\Requests\Api\Work\EndRequest;
use App\Http\Requests\Api\Work\StaffQuantityRequest;
use App\Http\Requests\Api\Work\StartRequest;
use App\Http\Resources\WorkResource;
use App\Models\VisitsSchedule;
use App\Repositories\ClientBranchesRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Services\WorkService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Log;
use Sentry;
use Throwable;

class WorkController extends BaseController
{
    public function __construct(
        protected ClientBranchesRepository $branchesRepository,
        protected OrdersRepository $ordersRepository,
    ) {
    }

    public function start(
        StartRequest $request,
        WorkService $workService
    ): JsonResponse {
        try {
            if ($request->getDate() !== null) {
                $date = Carbon::make(date('Y-m-d H:i:s', $request->getDate()));
            } else {
                $date = Carbon::now();
            }

            $work = $workService->start($request->getVisitId(), $date);
        } catch (Throwable $e) {
            Sentry::captureException($e);
            if ($e instanceof NotExistsServiceException) {
                return $this->error(404, $e->getMessage());
            }
            if ($e instanceof WrongParamsServiceException) {
                return $this->error(400, $e->getMessage());
            }
            return $this->error(404, $e->getMessage());
        }

        $workResource = new WorkResource($work);

        return $this->success($workResource);
    }

    public function finish(
        EndRequest $request,
        WorkService $workService,
        VisitsScheduleRepository $visitsScheduleRepository
    ): JsonResponse {
        if ($request->getDate() !== null) {
            $date = Carbon::make(date('Y-m-d H:i:s', $request->getDate()));
        } else {
            $date = Carbon::now();
        }

        $visit = $visitsScheduleRepository->find($request->getVisitId());

        if ($visit instanceof VisitsSchedule === false) {
            return $this->error(404, __('Visit not found'));
        }

//        $validator = Validator::make(
//            ['date' => $date],
//            ['date' => ['required', 'after:' . $visit->getWorkStartDatetime()->format('Y-m-d H:i:s')]]
//        );
//
//        $validator->validate();

        $work = $workService->finish(
            $request->getVisitId(),
            $date,
        );

        $workResource = new WorkResource($work);

        return $this->success($workResource);
    }

    public function staffQuantity(
        StaffQuantityRequest $request,
        WorkService $workService
    ): JsonResponse {
        try {
            $visit = $workService->setStaffQuantity(
                $request->getVisitId(),
                $request->getQuantity(),
            );
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }

        $workResource = new WorkResource($visit);

        return $this->success($workResource);
    }
}