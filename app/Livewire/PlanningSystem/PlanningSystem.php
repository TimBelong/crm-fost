<?php

declare(strict_types=1);

namespace App\Livewire\PlanningSystem;

use App\Enums\CalendarModes;
use App\Enums\VisitTypes;
use App\Repositories\EmployeesRepository;
use App\Repositories\ShiftRepository;
use App\Repositories\VisitsScheduleRepository;
use App\Services\InvoicesService;
use App\Services\PlanningSystemService;
use App\Services\ShiftAttendanceService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Sentry;
use Throwable;

class PlanningSystem extends Component
{
    use WithPagination;

    public Collection $employees;
    public EloquentCollection $visits;
    protected PlanningSystemService $planningSystemService;
    protected EmployeesRepository $employeesRepository;
    protected VisitsScheduleRepository $visitsScheduleRepository;
    protected ShiftAttendanceService $shiftAttendanceService;
    protected ShiftRepository $shiftRepository;
    protected InvoicesService $invoicesService;
    public int $daysInMonth;
    public Collection $shiftsByDay;
    public array $monthDays = [];
    public bool $supervisorMode = false;
    #[Url]
    public string $currentDate;
    #[Url]
    public string $viewMode = CalendarModes::DAY;
    #[Url]
    public string $visitType = VisitTypes::CUMULATIVE;
    #[Url]
    public string $activeTab = 'tab-employees';
    public string $employeeSearch = '';
    public string $visitSearch = '';
    public bool $confirmed = false;

    public function __construct()
    {
        $this->planningSystemService = app(PlanningSystemService::class);
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
        $this->shiftAttendanceService = app(ShiftAttendanceService::class);
        $this->shiftRepository = app(ShiftRepository::class);
        $this->invoicesService = app(InvoicesService::class);
    }

    public function mount(): void
    {
        if (empty($this->currentDate)) {
            $this->currentDate = Carbon::now()->format('Y-m-d');
        }

        $this->updateDaysInMonth();
        $this->loadEmployees();
        $this->shiftsByDay = collect();
        $this->loadShifts();
        $this->loadVisits();
    }

    public function render()
    {
        return view('pages/planning-system.livewire.planning-system');
    }

    public function updatedEmployeeSearch(): void
    {
        $this->loadEmployees();
    }

    public function updatedVisitSearch(): void
    {
        $this->loadVisits();
    }

    public function setActiveTab($tab): void
    {
        $this->activeTab = $tab;
    }

    public function updatedSupervisorMode($value): void
    {
        $this->supervisorMode = $value;
        $this->loadEmployees();
        $this->dispatch('supervisorModeChanged', ['mode' => $value]);
    }

    public function previousMonth(): void
    {
        $date = Carbon::parse($this->currentDate);

        if ($this->viewMode === CalendarModes::DAY) {
            $date = $date->subDay();
        } else {
            $date = $date->subMonth();
        }

        $this->currentDate = $date->format('Y-m-d');
        $this->updateDaysInMonth();
        $this->loadEmployees();
        $this->loadShifts();
        $this->loadVisits();

        $this->dispatch('dateChanged', [
            'mode' => $this->viewMode,
            'date' => $this->currentDate,
        ]);
    }

    public function nextMonth(): void
    {
        $date = Carbon::parse($this->currentDate);

        if ($this->viewMode === CalendarModes::DAY) {
            $date = $date->addDay();
        } else {
            $date = $date->addMonth();
        }

        $this->currentDate = $date->format('Y-m-d');
        $this->updateDaysInMonth();
        $this->loadEmployees();
        $this->loadShifts();
        $this->loadVisits();

        $this->dispatch('updateCalendar', [
            'mode' => $this->viewMode,
            'date' => $this->currentDate,
        ]);
    }

    public function getCurrentMonth(): string
    {
        return Carbon::parse($this->currentDate)->locale('en')->monthName;
    }

    public function getCurrentDate(): string
    {
        return Carbon::parse($this->currentDate)->format('d.m');
    }

    public function setViewMode(string $mode): void
    {
        $this->viewMode = $mode;
        if ($mode === CalendarModes::MONTH) {
            $this->currentDate = Carbon::now()->format('Y-m-d');
        }
        $this->updateDaysInMonth();
        $this->loadEmployees();
        $this->loadShifts();
        $this->loadVisits();
        $this->dispatch('viewModeChanged', ['mode' => $mode]);
    }

    private function updateDaysInMonth(): void
    {
        $date = Carbon::parse($this->currentDate);

        if ($this->viewMode === CalendarModes::DAY) {
            $tomorrow = $date->copy()->addDay();
            $this->monthDays = [$tomorrow->format('Y-m-d')];
        } else {
            $this->daysInMonth = $date->daysInMonth;
            $this->monthDays = range(1, $this->daysInMonth);
        }
    }

    private function loadEmployees(): void
    {
        if ($this->viewMode === CalendarModes::DAY) {
            $targetDate = Carbon::parse($this->currentDate)->addDay();
            $this->employees = $this->employeesRepository->findAvailableEmployees($targetDate, $this->employeeSearch);
        } else {
            $this->employees = $this->employeesRepository->getAllEmployees($this->employeeSearch);
        }
    }

    public function isEmployeeAvailable(int $employeeId): bool
    {
        if ($this->viewMode === CalendarModes::MONTH || $this->supervisorMode) {
            return true;
        }
        $targetDate = Carbon::parse($this->currentDate)->addDay();
        $hasShift = $this->shiftRepository->employeeHasShiftOnDate($employeeId, $targetDate);

        return !$hasShift;
    }

    #[On('load.shifts')]
    public function loadShifts(): void
    {
        $result = $this->planningSystemService->loadShifts(
            Carbon::parse($this->currentDate),
            $this->viewMode
        );

        $this->shiftsByDay = $result['shiftsByDay'];
        $this->loadEmployees();
        $this->checkConfirmation();
    }

    #[On('planning-system.change.employee')]
    public function onEmployeeDrop(int $employeeId, ?int $shiftId = null, ?string $date = null): void
    {
        try {
            $this->supervisorMode
                ?
                $this->planningSystemService->addSupervisorToShift($employeeId, $date, $shiftId)
                :
                $this->planningSystemService->addEmployeeToShift($employeeId, $shiftId);
            $this->loadShifts();
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    #[On('shift.remove.employee')]
    public function removeEmployeeFromShift(int $shiftId, int $employeeId): void
    {
        try {
            $this->shiftAttendanceService->removeEmployeeFromShift($shiftId, $employeeId);
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    #[On('visit.change.visit_type')]
    public function onVisitTypeChange(?string $visitType = null): void
    {
        try {
            $this->visitType = $visitType;
            $this->loadVisits();
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    #[On('planning-system.shift.create')]
    public function onShiftCreate(int $supervisorId, string $date): void
    {
        try {
            $this->planningSystemService->addSupervisorToShift($supervisorId, $date);
            $this->loadShifts();
            $this->dispatch('shift.operation.completed');
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    #[On('planning-system.change.visit')]
    public function onVisitShiftChange(int $visitId, int $shiftId): void
    {
        try {
            $this->planningSystemService->assignShiftToVisit($visitId, $shiftId);
            $this->dispatch('visit.operation.completed');
            $this->loadVisits();
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    #[On('load.visits')]
    public function loadVisits(): void
    {
        $this->visits = $this->planningSystemService->getFilteredVisits(
            $this->visitType,
            Carbon::parse($this->currentDate),
            $this->viewMode,
            $this->visitSearch
        );
    }

    public function checkConfirmation(): void
    {
        $targetDate = Carbon::parse($this->currentDate)->addDay();

        $shifts = $this->shiftRepository->findByDate($targetDate);

        $this->confirmed = true;

        if ($shifts->isEmpty()) {
            $this->confirmed = false;
        }

        foreach ($shifts as $shift) {
            if (empty($shift->getConfirmedAt())) {
                $this->confirmed = false;

                return;
            }
        }
    }

    #[On('planning-system.remove.shift')]
    public function removeShift(int $shiftId): void
    {
        try {
            $this->planningSystemService->removeShift($shiftId);
            $this->loadVisits();
            $this->loadShifts();
            $this->dispatch('shift.operation.completed');
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    #[On('planning-system.remove.visit')]
    public function removeVisit(int $shiftId, int $visitId): void
    {
        try {
            $this->planningSystemService->removeVisit($shiftId, $visitId);
            $this->loadVisits();
            $this->loadShifts();
            $this->dispatch('visit.operation.completed');
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function onVisitTimeChange(int $shiftId, ?string $value): void
    {
        try {
            $this->shiftRepository->update($shiftId, ['visit_time' => $value]);
            $this->loadShifts();
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function onWorkStartTimeChange(int $shiftId, ?string $value): void
    {
        try {
            $this->shiftRepository->update($shiftId, ['work_start_time' => $value]);
            $this->loadShifts();
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function onMeetingPointChange(int $shiftId, ?string $value): void
    {
        try {
            $this->shiftRepository->update($shiftId, ['meeting_point' => $value]);
            $this->loadShifts();
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function onDiscountChange(int $shiftId, bool $value): void
    {
        try {
            $this->shiftRepository->update($shiftId, ['has_discount' => $value]);
            $this->loadShifts();
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function confirm(): void
    {
        try {
            $targetDate = Carbon::parse($this->currentDate)->addDay();

            $shifts = $this->shiftRepository->findByDate($targetDate);

            foreach ($shifts as $shift) {
                $shift->setConfirmedAt(Carbon::now());
                $shift->save();
            }

            $this->confirmed = true;
            $this->dispatch('success', __('Day confirmed successfully'));
        } catch (Throwable $e) {
            Sentry::captureException($e);
            $this->confirmed = false;
            $this->dispatch('error', __('Confirmation failed'));
        }
    }

    public function generateInvoices(): void
    {
        try {
            $targetDate = Carbon::parse($this->currentDate)->addDay();

            $shifts = $this->shiftRepository->findByDate($targetDate);

            if ($shifts->isEmpty()) {
                $this->dispatch('error', __('No shifts found for the selected date'));

                return;
            }

            $this->invoicesService->generateInvoicesFromShifts($shifts, $targetDate);

            $this->dispatch('success', __('Invoices generated successfully'));
            $this->loadVisits();
        } catch (Throwable $e) {
            $this->dispatch('error', __('Error generating invoices: ') . $e->getMessage());
        }
    }
}