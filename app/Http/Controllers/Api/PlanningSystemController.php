<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Exceptions\Services\NotExistsServiceException;
use App\Exceptions\Services\WrongParamsServiceException;
use App\Http\Requests\Api\PlanningSystem\AddEmployeeHoursToShiftRequest;
use App\Http\Requests\Api\PlanningSystem\CreateShiftRouteRequest;
use App\Http\Requests\Api\PlanningSystem\EmployeeAbsenceRequest;
use App\Http\Requests\Api\Shift\StartRequest;
use App\Http\Requests\Api\Shift\StopRequest;
use App\Http\Resources\PlanningSystem\ShiftAttendanceResource;
use App\Http\Resources\PlanningSystem\ShiftResource;
use App\Http\Resources\PlanningSystem\ShiftRouteResource;
use App\Models\Shift;
use App\Models\ShiftRoute;
use App\Repositories\ShiftRepository;
use App\Repositories\ShiftRouteRepository;
use App\Services\ShiftAttendanceService;
use App\Services\PlanningSystemService;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Illuminate\Http\JsonResponse;
use Throwable;

class PlanningSystemController extends BaseController
{
    public function __construct(
        protected ShiftRepository $shiftRepository,
        protected PlanningSystemService $planningSystemService
    ) {
    }

    public function getShift(Shift $shift): JsonResponse
    {
        try {
            $shiftData = $this->shiftRepository->find($shift->getId());
            if (!$shiftData) {
                return $this->error(404, 'Shift not found');
            }
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }

        return $this->success(new ShiftResource($shiftData));
    }

    public function storeRouteToShift(
        CreateShiftRouteRequest $request,
        ShiftRouteRepository $shiftRouteRepository,
        int $shiftId
    ): JsonResponse {
        try {
            $route = $shiftRouteRepository->create(
                [
                    'shift_id' => $shiftId,
                    'hour_start' => $request->getStart(),
                    'hour_end' => $request->getEnd(),
                    'type' => $request->getType(),
                    'note' => $request->getNote(),
                ]
            );
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }

        return $this->success(new ShiftRouteResource($route));
    }

    public function addEmployeeToShift(
        ShiftAttendanceService $service,
        int $shiftId,
        int $employeeId,
    ): JsonResponse {
        try {
            $shift = $this->shiftRepository->find($shiftId);

            $service->addEmployeeToShift($shiftId, $employeeId);

            return $this->success(new ShiftResource($shift));
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }
    }

    public function removeEmployeeFromShift(
        ShiftAttendanceService $visitAttendanceService,
        int $shiftId,
        int $employeeId,
    ): JsonResponse {
        try {
            $visitAttendanceService->removeEmployeeFromShift($shiftId, $employeeId);

            return $this->success();
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (\Exception $e) {
            return $this->error(500, $e->getMessage());
        }
    }

    public function employeeAbsence(
        EmployeeAbsenceRequest $request,
        ShiftAttendanceService $visitAttendanceService,
        int $shiftId,
        int $employeeId,
    ): JsonResponse {
        try {
            $result = $visitAttendanceService->updateEmployeeAbsenceInShift(
                $shiftId,
                $employeeId,
                $request->getAbsence()
            );

            return $this->success(
                [
                    'success' => $result,
                    'message' => $result ? 'Employee absence updated successfully.'
                        : 'Failed to update employee absence.',
                ]
            );
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (\Exception $e) {
            return $this->error(500, $e->getMessage());
        }
    }

    public function addEmployeeHours(
        AddEmployeeHoursToShiftRequest $request,
        ShiftAttendanceService $visitAttendanceService,
        int $shiftId,
        int $employeeId,
    ): JsonResponse {
        try {
            $start = Carbon::createFromTimestamp($request->getStart());
            $end = Carbon::createFromTimestamp($request->getEnd());

            $result = $visitAttendanceService->addEmployeeHoursInShift(
                $shiftId,
                $employeeId,
                $start,
                $end,
                $request->getNote()
            );

            return $this->success(new ShiftAttendanceResource($result));
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }
    }

    public function removeRoute(ShiftRouteRepository $repository, int $routeId): JsonResponse {
        try {
            $route = $repository->find($routeId);

            if ($route instanceof ShiftRoute === false) {
                return $this->error(404, 'Shift route not found.');
            }

            $result = $repository->delete($routeId);

            return $this->success(
                [
                    'success' => $result,
                    'message' => $result ? 'Shift route deleted successfully.'
                        : 'Failed to delete Shift route.',
                ]
            );
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (Throwable $e) {
            return $this->error(500, $e->getMessage());
        }
    }

    public function startShift(StartRequest $request, int $shiftId): JsonResponse
    {
        try {
            if ($request->getDate() !== null) {
                $date = Carbon::createFromTimestamp($request->getDate());
            } else {
                $date = Carbon::now();
            }

            $shift = $this->planningSystemService->startShiftWork($shiftId, $date);
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (AccessDeniedHttpException $e) {
            return $this->error(403, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }

        $shiftResource = new ShiftResource($shift);
        return $this->success($shiftResource);
    }

    public function stopShift(StopRequest $request, int $shiftId): JsonResponse
    {
        try {
            if ($request->getDate() !== null) {
                $date = Carbon::createFromTimestamp($request->getDate());
            } else {
                $date = Carbon::now();
            }

            $shift = $this->planningSystemService->stopShiftWork($shiftId, $date);
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (AccessDeniedHttpException $e) {
            return $this->error(403, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }

        $shiftResource = new ShiftResource($shift);
        return $this->success($shiftResource);
    }
}