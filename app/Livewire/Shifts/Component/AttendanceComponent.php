<?php

namespace App\Livewire\Shifts\Component;

use App\DataObjects\ShiftAttendanceDto;
use App\DataObjects\ShiftRoutesDto;
use App\Livewire\Forms\VisitAttendanceForm;
use App\Models\Employees;
use App\Models\ShiftAttendance;
use App\Models\VisitsSchedule;
use App\Repositories\EmployeesRepository;
use App\Repositories\ShiftAttendanceRepository;
use App\Repositories\ShiftRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Repositories\WageRatesRepository;
use App\Services\ShiftAttendanceService;
use App\Services\ShiftVisitService;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class AttendanceComponent extends Component
{
    public VisitAttendanceForm $form;
    public ?VisitsSchedule $visit = null;
    public ?ShiftAttendance $attendance = null;
    public ?Employees $supervisor = null;
    protected ?ShiftAttendanceRepository $visitAttendanceRepository;
    protected ?EmployeesRepository $employeesRepository = null;
    protected ?ShiftRepository $shiftRepository = null;
    protected ?VisitsScheduleRepository $visitRepository = null;
    protected ?WageRatesRepository $wageRatesRepository = null;
    protected ?ShiftAttendanceService $attendanceService = null;
    protected ?ShiftVisitService $shiftVisitService = null;

    public function __construct()
    {
        $this->visitAttendanceRepository = app(ShiftAttendanceRepository::class);
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->shiftRepository = app(ShiftRepository::class);
        $this->visitRepository = app(VisitsScheduleRepository::class);
        $this->attendanceService = app(ShiftAttendanceService::class);
        $this->shiftVisitService = app(ShiftVisitService::class);
        $this->wageRatesRepository = app(WageRatesRepository::class);
    }

    public function mount(?int $shiftId = null): void
    {
        $shift = $this->shiftRepository->find($shiftId);
        $this->form->setShiftId($shiftId);
        $this->form->setShift($shift);
        $this->form->setSupervisorId($shift->getSupervisorId());
        $this->form->setSupervisor($this->employeesRepository->find($shift->getSupervisorId()));
        $this->form->setShiftRoutes($this->attendanceService->mapShiftRoutes($shift->shiftRoutes));
        $this->form->setShiftAttendanceItems($this->shiftVisitService->mapShiftAttendance($shift->shiftAttendance));
    }

    #[On('attendance.change.route_type')]
    public function changeVisitRouteType(?string $type = null, ?string $value = null, ?int $index = null): void
    {
        if ($index !== null) {
            $item = $this->form->shiftRoutes->get($index, new ShiftRoutesDto());
            $item->setType($type);
            $this->form->shiftRoutes->put($index, $item);
        }
        $this->skipRender();
    }

    public function onRouteTimeChange($type, $value, $index): void
    {
        $shiftRoutesDto = $this->form->shiftRoutes->get($index, new ShiftRoutesDto());

        if ($type == 'start') {
            $shiftRoutesDto->setHourStart($value);
        } elseif ($type == 'end') {
            $shiftRoutesDto->setHourEnd($value);
        }

        $this->form->shiftRoutes->put($index, $shiftRoutesDto);
    }

    public function onAttendanceTimeChange($type, $value, $index): void
    {
        $attendanceDto = $this->form->attendanceItems->get($index, new ShiftAttendanceDto());

        // Update the edited field
        if ($type === 'start') {
            $attendanceDto->setFrom($value);
        } elseif ($type === 'end') {
            $attendanceDto->setTo($value);
        }

        // If user edits any row except the first one, mark it as manual so it won't be overwritten later
        if ($index > 0) {
            $attendanceDto->setManualTime(true);
        }

        // Put immediately to keep Livewire state in sync
        $this->form->attendanceItems->put($index, $attendanceDto);

        // If it's the first row, propagate the changed field to others that are not marked as manual
        if ($index === 0) {
            foreach ($this->form->attendanceItems as $i => $item) {
                if ($i === 0) continue;

                // Only propagate to items where the user hasn't manually set times
                if (method_exists($item, 'getManualTime') && $item->getManualTime() === false) {
                    if ($type === 'start') {
                        $item->setFrom($attendanceDto->getFrom());
                    } elseif ($type === 'end') {
                        $item->setTo($attendanceDto->getTo());
                    }

                    // Keep absence auto-toggle consistent for updated items
                    $iFrom = $item->getFrom();
                    $iTo = $item->getTo();
                    if ((empty($iFrom) || $iFrom === '') && (empty($iTo) || $iTo === '')) {
                        $item->setAbsence(true);
                    } elseif (!empty($iFrom) && !empty($iTo)) {
                        $item->setAbsence(false);
                    }

                    $this->form->attendanceItems->put($i, $item);
                }
            }
        }

        // Absence auto-toggle for the currently edited item
        $from = $attendanceDto->getFrom();
        $to = $attendanceDto->getTo();
        if ((empty($from) || $from === '') && (empty($to) || $to === '')) {
            $attendanceDto->setAbsence(true);
        } elseif (!empty($from) && !empty($to)) {
            $attendanceDto->setAbsence(false);
        }

        $this->form->attendanceItems->put($index, $attendanceDto);
    }

    #[On('attendance.change.employee_id')]
    public function changeAttendanceEmployee(
        ?int $employeeId = null,
        ?string $employeeName = null,
        ?string $value = null,
        ?int $index = null
    ): void {
        if ($index !== null && $this->form->attendanceItems->has($index)) {
            /** @var ShiftAttendanceDto $item */
            $item = $this->form->attendanceItems->get($index);
            $item->setEmployeeId($employeeId);
            $item->setEmployee($this->shiftVisitService->getEmployeeDtoFromRepository($employeeId));

            $this->form->attendanceItems->put($index, $item);
        }
        $this->skipRender();
    }

    #[On('attendance.change.supervisor')]
    public function changeAttendanceSupervisor(?int $supervisorId = null): void
    {
        $this->form->setSupervisorId($supervisorId);
        $this->form->setSupervisor($this->employeesRepository->find($supervisorId));
        $this->skipRender();
    }

    public function changeAttendancePaid(?string $date = null, ?int $index = null): void
    {
        if ($index !== null && $this->form->attendanceItems->has($index)) {
            /** @var ShiftAttendanceDto $item */
            $item = $this->form->attendanceItems->get($index);

            $paidDate = $date ? Carbon::parse($date) : null;

            $item->setPaid($paidDate);
            $this->form->attendanceItems->put($index, $item);
        }
        $this->skipRender();
    }

    public function addVisitGroupRoute(): void
    {
        $this->form->shiftRoutes->push(new ShiftRoutesDto());
    }

    public function removeGroupRote(int $index): void
    {
        $this->form->shiftRoutes->forget($index);
    }

    public function addAttendanceItem(): void
    {
        $this->form->attendanceItems->push(new ShiftAttendanceDto());
    }

    public function removeAttendanceItem(int $index): void
    {
        $this->form->attendanceItems->forget($index);
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}