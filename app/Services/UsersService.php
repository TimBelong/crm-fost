<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\Services\AuthorizationFailedException;
use App\Helpers\Uuid;
use App\Http\Resources\UserAuthResource;
use App\Models\Employees;
use App\Models\VisitsSchedule;
use App\Repositories\EmployeesRepository;
use App\Repositories\OrdersRepository;
use App\Repositories\ShiftRepository;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;

class UsersService
{
    public function __construct(
        protected EmployeesRepository $employeesRepository,
        protected VisitsScheduleRepository $visitsScheduleRepository,
        protected ShiftRepository $shiftRepository,
        protected OrdersRepository $ordersRepository
    ) {
    }

    public function auth(string $pin, Carbon $date): UserAuthResource
    {
        $employee = $this->employeesRepository->getByPin($pin);

        if ($employee instanceof Employees === false) {
            throw new AuthorizationFailedException(__('Wrong pin code'));
        }

        $visits = $this->visitsScheduleRepository->getVisitByEmployeeId($employee->getId(), $date);
        $token = $employee->user->createToken(Uuid::generate())->plainTextToken;
        $roles = $employee->user->roles->pluck('name')->toArray();
        $permissions = $employee->user->permissions->pluck('name')->toArray();
        $shift = $this->shiftRepository->getShiftByEmployeeId($employee->getId(), $date);

        $authRecource = new UserAuthResource($employee);
        $authRecource->withVisits($visits);
        $authRecource->withToken($token);
        $authRecource->withRoles($roles);
        $authRecource->withPermissions($permissions);
        $authRecource->withShift($shift);

        return $authRecource;
    }
}