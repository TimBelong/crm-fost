<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\VisitStatuses;
use App\Exceptions\Services\NotExistsServiceException;
use App\Models\VisitsSchedule;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Sentry;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

class WorkService
{
    public function __construct(
        protected VisitsScheduleRepository $visitsScheduleRepository
    ) {
    }

    public function start(int $visitId, Carbon $date): VisitsSchedule
    {
        $visit = $this->getVisitAndCheckAccess($visitId);
        
        $this->logVisitAction($visit, 'started', $date);

        $visit->setWorkStartDatetime($date);
        $visit->setStatus(VisitStatuses::WORK_IN_PROGRESS);
        $visit->save();

        $this->updateShiftStartTime($visit, $date);

        return $visit;
    }

    public function finish(int $visitId, Carbon $date): VisitsSchedule
    {
        $visit = $this->getVisitAndCheckAccess($visitId);
        
        $this->logVisitAction($visit, 'finished', $date);

//        if ($visit->getWorkEndDatetime() !== null) {
//            throw new WrongParamsServiceException(__('Work on branch already finished'));
//        }

        $visit->setWorkEndDatetime($date);
        $visit->setStatus(VisitStatuses::WORK_FINISHED);
        $visit->save();

        $this->updateShiftEndTime($visit, $date);

        return $visit;
    }

    private function getVisitAndCheckAccess(int $visitId): VisitsSchedule
    {
        $visit = $this->visitsScheduleRepository->findById($visitId);

        if ($visit instanceof VisitsSchedule === false) {
            throw new NotExistsServiceException(__('Visit not found'));
        }

        if ($visit->employee?->getUserId() !== Auth::user()->getId()) {
            throw new AccessDeniedHttpException();
        }

        return $visit;
    }

    private function logVisitAction(VisitsSchedule $visit, string $action, Carbon $date): void
    {
        $employee = Auth::user()->employee;
        
        Sentry::captureMessage(
            $employee?->getFullName() . ', Visit ' . $action . ': ' . $visit->clientBranch->getLabel() 
            . ', date: ' . $date->format('Y-m-d H:i:s') 
            . ', car: lat: ' . $visit->car?->getLatitude() 
            . ', lng: ' . $visit->car?->getLongitude(),
            Sentry\Severity::info()
        );
    }

    private function updateShiftStartTime(VisitsSchedule $visit, Carbon $date): void
    {
        if (!$visit->hasShift()) {
            return;
        }

        $shift = $visit->firstShift();

        if (empty($shift->getWorkStartDatetime()) || $date->lt($shift->getWorkStartDatetime())) {
            $shift->setWorkStartDatetime($date);
            $shift->save();
        }

        foreach ($shift->shiftAttendance as $attendance) {
            if (empty($attendance->getFrom()) || $date->lt($attendance->getFrom())) {
                $attendance->setFrom($date);
                $attendance->save();
            }
        }
    }

    private function updateShiftEndTime(VisitsSchedule $visit, Carbon $date): void
    {
        if (!$visit->hasShift()) {
            return;
        }

        $shift = $visit->firstShift();

        if (empty($shift->getWorkEndDatetime()) || $date->gt($shift->getWorkEndDatetime())) {
            $shift->setWorkEndDatetime($date);
            $shift->save();
        }

        foreach ($shift->shiftAttendance as $attendance) {
            if (empty($attendance->getTo()) || $date->gt($attendance->getTo())) {
                $attendance->setTo($date);
                $attendance->save();
            }
        }
    }

    public function setStaffQuantity(int $visitId, int $quantity): VisitsSchedule
    {
        $visit = $this->visitsScheduleRepository->findById($visitId);

        if ($visit instanceof VisitsSchedule === false) {
            throw new NotExistsServiceException(__('Visit not found'));
        }

        $visit->setStaffQty($quantity);
        $visit->save();

        return $visit;
    }
}