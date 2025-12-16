<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Enums\EmployeeRoles;
use App\Exceptions\Services\NotExistsServiceException;
use App\Exceptions\Services\WrongParamsServiceException;
use App\Filters\Api\EmployeeFilters;
use App\Filters\Api\ShiftFilters;
use App\Helpers\Token;
use App\Http\Requests\Employees\CreateRequest;
use App\Http\Resources\EmployeePingResource;
use App\Http\Resources\EmployeeResource;
use App\Http\Resources\PlanningSystem\ShiftResource;
use App\Models\Employees;
use App\Repositories\EmployeesRepository;
use App\Repositories\ShiftRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;
use Random\RandomException;

class EmployeesController extends BaseController
{
    public function list(
        EmployeeFilters $filters,
        EmployeesRepository $repository
    ): JsonResponse|AnonymousResourceCollection {
        return $this->successCollection($repository->filteredAll($filters), EmployeeResource::class);
    }

    public function shift(
        ShiftFilters $filters,
        ShiftRepository $repository
    ): JsonResponse|AnonymousResourceCollection {
        return $this->successCollection($repository->filteredAll($filters), ShiftResource::class);
    }

    public function store(
        CreateRequest $request,
        EmployeesRepository $employeesRepository
    ): JsonResponse {
        try {

            $email = $request->getEmail();

            if (empty($email)) {
                $first = strtolower(Str::slug($request->getFirstName()));
                $last = strtolower(Str::slug($request->getLastName()));
                $rand = random_int(1000, 9999);
                $email = "{$first}.{$last}{$rand}@foster24.com";
            }


            $employee = $employeesRepository->create(
                [
                    'pin' => Token::generatePin(6),
                    'first_name' => $request->getFirstName(),
                    'last_name' => $request->getLastName(),
                    'id_document' => $request->getIdDocument(),
                    'id_doc_valid_date' => $request->getIdDocumentValidDate(),
                    'residence_permit' => $request->getResidencePermit(),
                    'rest_permit_valid_date' => $request->getResidencePermitValidDate(),
                    'email' => $email,
                ]
            );
            $employeesRepository->addRoles($employee, [EmployeeRoles::EMPLOYEE]);
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        } catch (RandomException $e) {
        }

        $employeeResource = new EmployeeResource($employee);

        return $this->success($employeeResource);
    }

    public function insertPing(
        EmployeesRepository $employeesRepository
    ): JsonResponse {
        try {
            $employee = $employeesRepository->findByAuthUser();

            if ($employee instanceof Employees) {
                $employee->setLastOnlineTime(now());
                $employee->save();
            }
        } catch (NotExistsServiceException $e) {
            return $this->error(404, $e->getMessage());
        } catch (WrongParamsServiceException $e) {
            return $this->error(400, $e->getMessage());
        }

        $employeeResource = new EmployeePingResource($employee);

        return $this->success($employeeResource);
    }
}