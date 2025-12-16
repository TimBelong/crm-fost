<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\Services\NotExistsServiceException;
use App\Exceptions\Services\ServiceException;
use App\Models\Shift;
use App\Models\VisitsSchedule;
use App\Repositories\EmployeesRepository;
use App\Repositories\ShiftAttendanceRepository;
use App\Repositories\ShiftRepository;
use App\Repositories\ShiftVisitRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Enums\CalendarModes;
use Carbon\Carbon;
use App\Enums\VisitTypes;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Throwable;

class PlanningSystemService
{
    public function __construct(
        protected EmployeesRepository $employeesRepository,
        protected VisitsScheduleRepository $visitsScheduleRepository,
        protected ShiftVisitRepository $shiftVisitRepository,
        protected ShiftAttendanceRepository $shiftAttendanceRepository,
        protected ShiftRepository $shiftRepository,
        protected ShiftAttendanceService $shiftAttendanceService,
        protected ShiftVisitService $shiftVisitService,
    ) {
    }

    public function getCalendarData(int $year, int $month, ?Carbon $targetDate = null): array
    {
        if ($targetDate) {
            $shifts = Shift::with(
                [
                    'supervisor',
                    'shiftAttendance.employee',
                    'shiftVisits.visit.clientBranch',
                ]
            )->whereDate('date', $targetDate)
                ->orderBy('date')
                ->get();
        } else {
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate = Carbon::create($year, $month, 1)->endOfMonth();

            $shifts = Shift::with(
                [
                    'supervisor',
                    'shiftAttendance.employee',
                    'shiftVisits.visit.clientBranch',
                ]
            )
                ->whereBetween('date', [$startDate, $endDate])
                ->orderBy('date')
                ->get();
        }

        $shiftsByDay = $shifts->groupBy(function ($shift) {
            return Carbon::parse($shift->date)->day;
        })->map(function ($dayShifts) {
            return $dayShifts->sortBy('id')->values();
        });

        return [
            'shiftsByDay' => $shiftsByDay,
        ];
    }

    /**
     * @throws NotExistsServiceException
     * @throws ServiceException
     */
    public function addEmployeeToShift(int $employeeId, ?int $shiftId = null): void
    {
        if ($shiftId === null) {
            throw new ServiceException('Assign a supervisor to the visit first');
        }

        $this->shiftAttendanceService->addEmployeeToShift($shiftId, $employeeId);
    }

    /**
     * @throws ServiceException
     */
    public function addSupervisorToShift(int $employeeId, string $date, ?int $shiftId = null): void
    {
        $existingSupervisorShift = $this->shiftRepository->findBySupervisorAndDate($employeeId, $date);
        if ($existingSupervisorShift && (!$shiftId || $existingSupervisorShift->getId() !== $shiftId)) {
            throw new ServiceException('Employee is already assigned as supervisor for another shift on this date');
        }

        $shift = $this->shiftRepository->find($shiftId);
        if ($shift instanceof Shift) {
            $oldEmployeeId = $shift->getSupervisorId();
            $this->shiftRepository->update($shift->getId(), ['supervisor_id' => $employeeId]);
            $shiftAttendance = $this->shiftAttendanceRepository->findByEmployeeId($oldEmployeeId);

            if ($shiftAttendance) {
                $this->shiftAttendanceRepository->update($shiftAttendance->getId(), ['employee_id' => $employeeId]);
            }
        } else {
            $shift = $this->shiftRepository->create(
                [
                    'date' => $date,
                    'supervisor_id' => $employeeId,
                ]
            );
            $this->shiftAttendanceRepository->create(
                [
                    'shift_id' => $shift->getId(),
                    'employee_id' => $employeeId,
                    'from' => $date,
                    'to' => $date,
                ]
            );
        }
    }

    /**
     * @throws NotExistsServiceException
     */
    public function assignShiftToVisit(int $visitId, int $shiftId): void
    {
        $visit = $this->visitsScheduleRepository->findById($visitId);
        $shift = $this->shiftRepository->find($shiftId);

        if ($shift instanceof Shift === false) {
            throw new NotExistsServiceException('Fill the shift first');
        }

        if ($visit->getDate() !== $shift->getDate()) {
            if ($visit->isNonSchedule() === false) {
                $newShift = $this->shiftRepository->create(
                    ['date' => $visit->getDate(), 'supervisor_id' => $shift->getSupervisorId()]
                );

                foreach ($shift->shiftAttendance as $attendance) {
                    $this->shiftAttendanceRepository->create(
                        [
                            'shift_id' => $newShift->getId(),
                            'employee_id' => $attendance->getEmployeeId(),
                            'from' => $newShift->getDate(),
                            'to' => $newShift->getDate(),
                        ]
                    );
                }

                $shift = $newShift;
            }
        }

        $visit->setEmployeeId($shift->getSupervisorId());
        $visit->save();
        $visit->shifts()->sync([$shift->getId()]);
    }

    public function loadShifts(Carbon $currentDate, string $viewMode): array
    {
        $targetDate = $viewMode === CalendarModes::DAY
            ? $currentDate->copy()->addDay()
            : null;

        return $this->getCalendarData(
            $currentDate->year,
            $currentDate->month,
            $targetDate
        );
    }

    public function removeVisit(int $shiftId, int $visitId): void
    {
        $visit = $this->visitsScheduleRepository->findById($visitId);
        if ($visit instanceof VisitsSchedule) {
            $visit->shifts()->detach($shiftId);
            $visit->setEmployeeId(null);
            $visit->save();
        }
    }

    public function removeShift(int $shiftId): void
    {
        $shift = $this->shiftRepository->find($shiftId);
        if ($shift instanceof Shift) {
            $this->shiftRepository->delete($shiftId);
        }
    }

    public function getFilteredVisits(
        string $visitType,
        Carbon $currentDate,
        string $viewMode,
        string $searchTerm = ''
    ): Collection {
        return $this->visitsScheduleRepository->getFilteredVisits(
            $visitType,
            $currentDate,
            $viewMode,
            $searchTerm
        );
    }

    /**
     * @throws ServiceException
     */
    public function extendVisitsAndShift(
        SupportCollection $changedDates,
        bool $copyShift,
        ?string $newShiftDate,
        ?int $currentShiftId
    ): void {
        $currentShift = $currentShiftId ? $this->shiftRepository->find($currentShiftId) : null;

        $changedDates->each(function ($newDate, $visitId) use ($currentShift) {
            $this->extendVisit($visitId, $newDate, $currentShift);
        });

        if ($copyShift && $newShiftDate && $currentShiftId) {
            $this->copyShiftToDate($currentShiftId, $newShiftDate);
        }
    }

    /**
     * @throws ServiceException
     * @throws Throwable
     */
    public function extendVisit(int $visitId, string $newDate, ?Shift $currentShift): VisitsSchedule
    {
        try {
            $originalVisit = $this->visitsScheduleRepository->findById($visitId);

            if (!$originalVisit || $originalVisit->getDate() === $newDate) {
                return $originalVisit;
            }

            if ($this->visitsScheduleRepository->hasChildVisitOnDate($originalVisit->id, $newDate)) {
                throw new ServiceException(__('This visit has already been extended to the selected date'));
            }

            DB::beginTransaction();
            $newVisit = $this->visitsScheduleRepository->replicateWithServices($originalVisit, $newDate);

            if ($currentShift instanceof Shift) {
                $supervisorId = $currentShift->getSupervisorId();

                $existingShift = $this->shiftRepository->findBySupervisorAndDate($supervisorId, $newDate);

                if ($existingShift) {
                    $newVisit->shifts()->attach($existingShift->getId());
                    $newVisit->setEmployeeId($supervisorId);
                    $newVisit->save();

                    $this->copyAttendanceToShift($currentShift->shiftAttendance, $existingShift);
                } else {
                    $newShift = $this->shiftRepository->replicateToDate($currentShift, $newDate);
                    $newVisit->setEmployeeId($supervisorId);
                    $newVisit->save();
                    $newVisit->shifts()->sync([$newShift->getId()]);

                    $this->copyAttendanceToShift($currentShift->shiftAttendance, $newShift);
                }
            }
            DB::commit();
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return $newVisit;
    }

    private function copyAttendanceToShift($attendanceCollection, Shift $targetShift): void
    {
        foreach ($attendanceCollection as $attendance) {
            if (
                !$this->shiftAttendanceRepository->isEmployeeBusyOnDate(
                    $attendance->getEmployeeId(),
                    $targetShift->getDate()
                )
            ) {
                $this->shiftAttendanceRepository->replicateToShift($attendance, $targetShift->getId());
            }
        }
    }

    /**
     * @param int    $shiftId
     * @param string $newDate
     *
     * @throws ServiceException
     */
    public function copyShiftToDate(int $shiftId, string $newDate): Shift
    {
        $originalShift = $this->shiftRepository->find($shiftId);
        if ($originalShift instanceof Shift === false) {
            throw new ServiceException('Shift not found');
        }

        $newShift = $this->shiftRepository->findBySupervisorAndDate($originalShift->getSupervisorId(), $newDate);

        if ($newShift instanceof Shift === false) {
            $newShift = $this->shiftRepository->replicateToDate($originalShift, $newDate);
        }

        $this->copyAttendanceToShift($originalShift->shiftAttendance, $newShift);

        return $newShift;
    }

    private function buildVisitsQuery(string $visitType, Carbon $currentDate, string $viewMode): Collection
    {
        if (in_array($visitType, [VisitTypes::REGULAR, VisitTypes::ACCIDENT])) {
            $startDate = $currentDate->copy()->startOfMonth();

            return $this->visitsScheduleRepository->getVisitsByTypeFromDate($visitType, $startDate);
        }

        return match ($viewMode) {
            CalendarModes::DAY => $this->visitsScheduleRepository->getVisitsByTypeAndDate(
                $visitType,
                $currentDate->copy()->addDay()
            ),
            default => $this->visitsScheduleRepository->getVisitsByType($visitType, $currentDate)
        };
    }

    /**
     * @throws NotExistsServiceException
     * @throws Throwable
     */
    public function startShiftWork(int $shiftId, Carbon $date): Shift
    {
        $shift = $this->shiftRepository->find($shiftId);

        if ($shift instanceof Shift === false) {
            throw new NotExistsServiceException(__('Shift not found'));
        }

        DB::beginTransaction();
        try {

            $shift->setWorkStartDatetime($date);
            $shift->save();

            foreach ($shift->shiftAttendance as $attendance) {
                if ($attendance->employee->getIsDriver()) {
                    $attendance->setFrom($date);
                    $attendance->setTo(null);
                }
                $attendance->save();
            }
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }
        DB::commit();

        return $shift;
    }

    /**
     * @throws NotExistsServiceException
     * @throws Throwable
     */
    public function stopShiftWork(int $shiftId, Carbon $date): Shift
    {
        $shift = $this->shiftRepository->find($shiftId);

        if ($shift instanceof Shift === false) {
            throw new NotExistsServiceException(__('Shift not found'));
        }

        DB::beginTransaction();
        try {
            $shift->setWorkEndDatetime($date);
            $shift->save();

            foreach ($shift->shiftAttendance as $attendance) {
                if ($attendance->employee->getIsDriver()) {
                    $attendance->setTo($date);
                    $attendance->save();
                }
            }
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        DB::commit();

        return $shift;
    }
}