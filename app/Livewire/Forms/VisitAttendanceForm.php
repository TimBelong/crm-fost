<?php

namespace App\Livewire\Forms;

use App\DataObjects\ShiftAttendanceDto;
use App\Models\Employees;
use App\Models\Shift;
use App\Models\ShiftAttendance;
use App\Models\ShiftRoute;
use App\Services\ShiftAttendanceService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Form;
use Throwable;

class VisitAttendanceForm extends Form
{
    public ?Employees $employee = null;
    public ?Employees $supervisor = null;
    public ?Shift $shift = null;
    public ?ShiftAttendance $attendance = null;
    #[Validate('required|integer')]
    public ?int $shift_id = null;
    #[Validate('nullable|integer')]
    public ?int $employee_id = null;
    #[Validate('required|integer')]
    public ?int $supervisor_id = null;
    #[Validate('nullable|string')]
    public ?string $from = null;
    #[Validate('nullable|string')]
    public ?string $from_hours = null;
    #[Validate('nullable|string')]
    public ?string $from_minutes = null;
    #[Validate('nullable|string')]
    public ?string $to = null;
    #[Validate('nullable|string')]
    public ?string $to_hours = null;
    #[Validate('nullable|string')]
    public ?string $to_minutes = null;
    #[Validate('nullable|integer')]
    public ?int $hours = null;
    #[Validate('nullable|string')]
    public ?string $wage_per_hour = null;
    #[Validate('nullable|numeric')]
    public ?float $total = null;
    #[Validate('nullable|date')]
    public ?string $paid = null;
    #[Validate('nullable|string')]
    public ?string $note = null;
    #[Validate('nullable|string')]
    public ?string $route_note = null;
    #[Validate('nullable|string')]
    public ?string $work_departure_start = null;
    #[Validate('nullable|string')]
    public ?string $work_departure_end = null;
    #[Validate('nullable|string')]
    public ?string $work_return_start = null;
    #[Validate('nullable|string')]
    public ?string $work_return_end = null;
    #[Validate('nullable|string')]
    public ?string $work_start = null;
    #[Validate('nullable|string')]
    public ?string $work_end = null;
    /**
     * @var ShiftRoute[]|Collection|null
     */
    public array|Collection|null $shiftRoutes = null;
    /**
     * @var ShiftAttendanceDto[]|Collection|null
     */
    public array|Collection|null $attendanceItems = null;

    /**
     * @return ShiftAttendance|null
     */
    public function getAttendance(): ?ShiftAttendance
    {
        return $this->attendance;
    }

    /**
     * @param ShiftAttendance|null $attendance
     *
     * @return VisitAttendanceForm
     */
    public function setAttendance(?ShiftAttendance $attendance): VisitAttendanceForm
    {
        $this->attendance = $attendance;

        return $this;
    }

    public function getShift(): ?Shift
    {
        return $this->shift;
    }

    public function setShift(?Shift $shift): VisitAttendanceForm
    {
        $this->shift = $shift;

        return $this;
    }

    /**
     * @return array|Collection|null
     */
    public function getShiftAttendanceItems(): array|Collection|null
    {
        return $this->attendanceItems;
    }

    /**
     * @param array|Collection|null $visitAttendance
     *
     * @return VisitAttendanceForm
     */
    public function setShiftAttendanceItems(array|Collection|null $visitAttendance): VisitAttendanceForm
    {
        $this->attendanceItems = $visitAttendance;

        return $this;
    }

    public function getShiftId(): ?int
    {
        return $this->shift_id;
    }

    public function setShiftId(?int $shift_id): void
    {
        $this->shift_id = $shift_id;
    }

    public function getEmployeeId(): ?int
    {
        return $this->employee_id;
    }

    public function setEmployeeId(?int $employee_id): void
    {
        $this->employee_id = $employee_id;
    }

    public function getEmployee(): ?Employees
    {
        return $this->employee;
    }

    public function setEmployee(?Employees $employee): VisitAttendanceForm
    {
        $this->employee = $employee;

        return $this;
    }

    public function empoyeeLabel(): ?string
    {
        return $this->employee?->label();
    }

    public function getSupervisorId(): ?int
    {
        return $this->supervisor_id;
    }

    public function setSupervisorId(?int $supervisor_id): void
    {
        $this->supervisor_id = $supervisor_id;
    }

    public function getSupervisor(): ?Employees
    {
        return $this->supervisor;
    }

    public function setSupervisor(?Employees $supervisor): VisitAttendanceForm
    {
        $this->supervisor = $supervisor;

        return $this;
    }

    public function supervisorLabel(): ?string
    {
        return $this->supervisor?->label();
    }

    public function getFrom(): ?string
    {
        return $this->from;
    }

    public function setFrom(?string $from): void
    {
        $this->from = $from;
    }

    public function getFromDateTz(): string
    {
        if (empty($this->getFrom())) {
            return '';
        }

        return Carbon::parse($this->getFrom())->tz(config('app.timezone_display'))->format('Y-m-d H:i');
    }

    public function getTo(): ?string
    {
        return $this->to;
    }

    public function setTo(?string $to): void
    {
        $this->to = $to;
    }

    public function getToDateTz(): string
    {
        if (empty($this->getTo())) {
            return '';
        }

        return Carbon::parse($this->getTo())->tz(config('app.timezone_display'))->format('Y-m-d H:i');
    }

    public function getHours(): ?int
    {
        return $this->hours;
    }

    public function setHours(?int $hours): void
    {
        $this->hours = $hours;
    }

    public function getWagePerHour(): ?string
    {
        return $this->wage_per_hour;
    }

    public function setWagePerHour(?string $wage_per_hour): void
    {
        $this->wage_per_hour = $wage_per_hour;
    }

    public function getTotal(): ?float
    {
        return $this->total;
    }

    public function setTotal(?float $total): void
    {
        $this->total = $total;
    }

    public function getPaid(): ?string
    {
        return $this->paid;
    }

    public function setPaid(?string $paid): void
    {
        $this->paid = $paid;
    }

    public function getPaidDateTz(): string
    {
        if (empty($this->getPaid())) {
            return '';
        }

        return Carbon::parse($this->getPaid())->tz(config('app.timezone_display'))->format('Y-m-d H:i');
    }

    public function getNote(): ?string
    {
        return $this->note;
    }

    public function setNote(?string $note): void
    {
        $this->note = $note;
    }

    public function getRouteNote(): ?string
    {
        return $this->route_note;
    }

    public function setRouteNote(?string $route_note): void
    {
        $this->route_note = $route_note;
    }

    public function getWorkDepartureStart(): ?string
    {
        return $this->work_departure_start;
    }

    public function setWorkDepartureStart(?string $work_departure_start): void
    {
        $this->work_departure_start = $work_departure_start;
    }

    public function getWorkDepartureEnd(): ?string
    {
        return $this->work_departure_end;
    }

    public function setWorkDepartureEnd(?string $work_departure_end): void
    {
        $this->work_departure_end = $work_departure_end;
    }

    public function getWorkReturnStart(): ?string
    {
        return $this->work_return_start;
    }

    public function setWorkReturnStart(?string $work_return_start): void
    {
        $this->work_return_start = $work_return_start;
    }

    public function getWorkReturnEnd(): ?string
    {
        return $this->work_return_end;
    }

    public function setWorkReturnEnd(?string $work_return_end): void
    {
        $this->work_return_end = $work_return_end;
    }

    public function getWorkStart(): ?string
    {
        return $this->work_start;
    }

    public function setWorkStart(?string $work_start): void
    {
        $this->work_start = $work_start;
    }

    public function getWorkEnd(): ?string
    {
        return $this->work_end;
    }

    public function setWorkEnd(?string $work_end): void
    {
        $this->work_end = $work_end;
    }

    /**
     * @return array|Collection|null
     */
    public function getShiftRoutes(): array|Collection|null
    {
        return $this->shiftRoutes;
    }

    /**
     * @param array|Collection|null $shiftRoutes
     *
     * @return VisitAttendanceForm
     */
    public function setShiftRoutes(array|Collection|null $shiftRoutes): VisitAttendanceForm
    {
        $this->shiftRoutes = $shiftRoutes;

        return $this;
    }

    /**
     * @throws ValidationException|Throwable
     */
    public function syncRecords(): bool
    {
        $this->validate();

        DB::beginTransaction();

        try {
            /** @var ShiftAttendanceService $shiftAttendanceService */
            $shiftAttendanceService = app(ShiftAttendanceService::class);

            if ($this->shiftRoutes->isNotEmpty()) {
                $shiftAttendanceService->syncShiftRoutes(
                    $this->getShiftId(),
                    $this->getShiftRoutes()
                );
            }

            if (!empty($this->attendanceItems)) {
                $shiftAttendanceService->syncShiftAttendance(
                    $this->getShiftId(),
                    $this->getShiftAttendanceItems()
                );
            }
        } catch (Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        DB::commit();
        $this->reset();

        return true;
    }
}
