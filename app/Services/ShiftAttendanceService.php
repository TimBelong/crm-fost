<?php

declare(strict_types=1);

namespace App\Services;

use App\DataObjects\EmployeesDto;
use App\DataObjects\ShiftAttendanceDto;
use App\DataObjects\ShiftRoutesDto;
use App\Exceptions\Services\NotExistsServiceException;
use App\Exceptions\Services\ServiceException;
use App\Models\Employees;
use App\Models\Shift;
use App\Models\ShiftAttendance;
use App\Models\ShiftRoute;
use App\Repositories\ShiftAttendanceRepository;
use App\Repositories\ShiftRepository;
use App\Repositories\ShiftRouteRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class ShiftAttendanceService
{
    public function __construct(
        private readonly ?ShiftAttendanceRepository $shiftAttendanceRepository = null,
        private readonly ?ShiftRouteRepository $shiftRouteRepository = null,
        private readonly ?ShiftRepository $shiftRepository = null,
    ) {
    }

    /**
     * @param int                          $shiftId
     * @param ShiftRoute[]|Collection|null $shiftRoutes
     *
     * @return void
     * @throws ValidationException
     */
    public function syncShiftRoutes(int $shiftId, array|Collection|null $shiftRoutes = []): void
    {
        Validator::make(
            $shiftRoutes->toArray(),
            [
                '*.type' => 'required|string',
                '*.hour_start' => 'required|string',
                '*.hour_end' => 'required|string',
            ],
            validationMessages()
        )->validate();

        $this->syncEntities($shiftId, $shiftRoutes, $this->shiftRouteRepository, fn(ShiftRoutesDto $item) => [
            'shift_id' => $shiftId,
            'hour_start' => $item->getHourStart(),
            'hour_end' => $item->getHourEnd(),
            'note' => $item->getNote(),
            'type' => $item->getType(),
        ]);
    }

    /**
     * @param int                               $shiftId
     * @param ShiftAttendance[]|Collection|null $items
     *
     * @return void
     * @throws ValidationException
     */
    public function syncShiftAttendance(int $shiftId, array|Collection|null $items = []): void
    {
        Validator::make(
            $items->toArray(),
            [
                '*.employee_id' => 'required|int',
            ],
            validationMessages()
        )->validate();

        $this->syncEntities($shiftId, $items, $this->shiftAttendanceRepository, fn(ShiftAttendanceDto $item) => [
            'shift_id' => $shiftId,
            'employee_id' => $item->getEmployeeId(),
            'from' => $item->getFrom(),
            'to' => $item->getTo(),
            'hours' => $item->getHours(),
            'total' => $item->getTotal(),
            'paid' => $item->getPaid(),
            'absence' => $item->getAbsence(),
            'note' => $item->getNote(),
        ]);
    }

    private function syncEntities(
        int $shiftId,
        array|Collection|null $items,
        ShiftRouteRepository|ShiftAttendanceRepository $repository,
        callable $dataMapper
    ): void {
        $existingIds = $repository->getItemsByShiftId($shiftId)->pluck('id');

        $incomingIds = collect($items)->pluck('id')->filter();
        $idsToDelete = $existingIds->diff($incomingIds)->toArray();

        if (!empty($idsToDelete)) {
            $repository->deleteItems($idsToDelete);
        }

        collect($items)->each(function ($item) use ($shiftId, $existingIds, $repository, $dataMapper) {
            $params = $dataMapper($item);

            $existingIds->contains($item->getId())
                ? $repository->update($item->getId(), $params)
                : $repository->create($params);
        });
    }

    public function mapShiftRoutes(\Illuminate\Database\Eloquent\Collection $items): Collection
    {
        if ($items->isEmpty()) {
            return collect();
        }

        return $items->map(function (ShiftRoute $item) {
            $routeItem = new ShiftRoutesDto(
                id:         $item->getId(),
                shift_id:   $item->getShiftId(),
                hour_start: $item->getHourStart(),
                hour_end:   $item->getHourEnd(),
                type:       $item->getType(),
                note:       $item->getNote(),
            );

            return $routeItem;
        })->collect();
    }

    public function createShiftAttendanceDto(Employees $employee, ?int $shiftId = null): ShiftAttendanceDto
    {
        $employee = new EmployeesDto(
            id:          $employee->getId(),
            first_name:  $employee->getFirstName(),
            last_name:   $employee->getLastName(),
            id_document: $employee->getIdDocument()
        );

        return new ShiftAttendanceDto(
            id:          null,
            shift_id:    $shiftId,
            employee_id: $employee->getId(),
            from:        null,
            to:          null,
            hours:       0,
            total:       null,
            paid:        null,
            note:        null,
            employee:    $employee
        );
    }

    public function addEmployeeToAttendance($visitAttendance, Employees $employee, ?int $shiftId): void
    {
        if (!$visitAttendance->firstWhere('employee_id', $employee->getId())) {
            $visitAttendance->push($this->createShiftAttendanceDto($employee, $shiftId));
        }
    }

    /**
     * @throws NotExistsServiceException
     * @throws ServiceException
     */
    public function addEmployeeToShift(int $shiftId, int $employeeId): bool
    {
        $attendance = $this->shiftAttendanceRepository->findByShiftAndEmployee($shiftId, $employeeId);
        $shift = $this->shiftRepository->find($shiftId);

        if ($attendance instanceof ShiftAttendance) {
            throw new ServiceException('Employee is already in the shift.');
        }

        $shiftsOnSameDay = $this->shiftRepository->findByDate(Carbon::parse($shift->getDate()));
        foreach ($shiftsOnSameDay as $existingShift) {
            if ($existingShift->getId() !== $shiftId) {
                if ($existingShift->getSupervisorId() === $employeeId) {
                    throw new ServiceException('Employee is already a supervisor of another shift on this day.');
                }
                $existingAttendance = $this->shiftAttendanceRepository->findByShiftAndEmployee(
                    $existingShift->getId(),
                    $employeeId
                );
                if ($existingAttendance instanceof ShiftAttendance) {
                    throw new ServiceException('Employee is already assigned to another shift on this day.');
                }
            }
        }

        $attendance = $this->shiftAttendanceRepository->create(
            [
                'shift_id' => $shiftId,
                'employee_id' => $employeeId,
                'from' => $shift->getDate(),
                'to' => $shift->getDate(),
            ]
        );

        return $attendance instanceof ShiftAttendance;
    }

    /**
     * @throws NotExistsServiceException
     */
    public function removeEmployeeFromShift(int $shiftId, int $employeeId): bool
    {
        $attendance = $this->shiftAttendanceRepository->findByShiftAndEmployee($shiftId, $employeeId);

        if ($attendance instanceof ShiftAttendance === false) {
            throw new NotExistsServiceException('Attendance record not found for this employee in the shift.');
        }

        return $this->shiftAttendanceRepository->delete($attendance->getId());
    }

    /**
     * @param int  $shiftId
     * @param int  $employeeId
     * @param bool $absence
     *
     * @return bool
     * @throws NotExistsServiceException
     */
    public function updateEmployeeAbsenceInShift(int $shiftId, int $employeeId, bool $absence): bool
    {
        $attendance = $this->shiftAttendanceRepository->findByShiftAndEmployee($shiftId, $employeeId);

        if ($attendance instanceof ShiftAttendance === false) {
            throw new NotExistsServiceException('Attendance record not found for this employee in the shift.');
        }

        $attendance->setAbsence($absence);

        return $attendance->save();
    }

    /**
     * @param int    $shiftId
     * @param int    $employeeId
     * @param string $start
     * @param string $end
     * @param string $note
     *
     * @return ShiftAttendance
     * @throws NotExistsServiceException
     */
    public function addEmployeeHoursInShift(
        int $shiftId,
        int $employeeId,
        Carbon $start,
        Carbon $end,
        string $note = '',
    ): ShiftAttendance {
        $attendance = $this->shiftAttendanceRepository->findByShiftAndEmployee($shiftId, $employeeId);

        if ($attendance instanceof ShiftAttendance === false) {
            throw new NotExistsServiceException('Attendance record not found for this employee in the shift.');
        }

        if ($attendance->shift instanceof Shift === false) {
            throw new NotExistsServiceException('Shift not found for this attendance record.');
        }

        if ($attendance->shift?->getSupervisorId() === $employeeId) {
            foreach ($attendance->shift->shiftAttendance as $shiftAttendance) {
                $shiftAttendance->setAbsence(false);

                if (empty($shiftAttendance->getFrom())) {
                    $shiftAttendance->setFrom($start);
                }

                if (empty($shiftAttendance->getTo())) {
                    $shiftAttendance->setTo($end);
                }

                $shiftAttendance->save();
            }
        } else {
            $attendance->setAbsence(false);
            $attendance->setFrom($start);
            $attendance->setTo($end);
            $attendance->setNote($note);
            $attendance->save();
        }

        return $attendance;
    }
}
