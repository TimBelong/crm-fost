<?php

namespace App\Livewire\PlanningSystem;

use App\Livewire\Employees\EmployeeComponent;
use App\Models\Shift;
use App\Models\VisitsSchedule;
use App\Services\PlanningSystemService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use App\Repositories\ShiftRepository;
use App\Repositories\VisitsScheduleRepository;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class ExtendVisitsModal extends EmployeeComponent
{
    public Collection $visits;
    public SupportCollection $changedDates;
    public bool $copyShift = false;
    public ?string $newShiftDate = null;
    public ?int $currentShiftId = null;

    protected ?ShiftRepository $shiftRepository = null;
    protected VisitsScheduleRepository $visitsScheduleRepository;
    protected PlanningSystemService $planningSystemService;


    public function __construct()
    {
        $this->shiftRepository = app(ShiftRepository::class);
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
        $this->planningSystemService = app(PlanningSystemService::class);
    }

    public function mount(): void
    {
        $this->visits = new Collection();
        $this->changedDates = collect();
        $this->copyShift = false;
        $this->newShiftDate = null;
    }

    #[On('modal.extend-visits')]
    public function mountVisits(?int $shiftId = null): void
    {
        $this->currentShiftId = $shiftId;
        $shift = $this->shiftRepository->find($shiftId);
        if ($shift instanceof Shift) {
            $this->visits = $shift->visits()->with('clientBranch')->get();
            $this->changedDates = collect();
            $this->newShiftDate = $shift->getDate();
            foreach ($this->visits as $visit) {
                $this->changedDates->put($visit->id, $visit->getDate());
            }
        } else {
            $this->visits = new Collection();
            $this->changedDates = collect();
            $this->copyShift = false;
            $this->newShiftDate = null;
        }
    }

    #[On('visit.extend.change.visit_date')]
    public function updateVisitDate(int $visitId, string $date): void
    {
        $this->changedDates->put($visitId, $date);
        $this->skipRender();
    }

    #[On('shift.change.date')]
    public function updateShiftDate(string $date): void
    {
        $this->newShiftDate = $date;
        $this->skipRender();
    }

    public function render()
    {
        return view('pages/planning-system.livewire.extend-visits-modal', [
            'action' => 'update',
        ]);
    }

    public function extendVisits(): void
    {
        try {
            $this->planningSystemService->extendVisitsAndShift(
                $this->changedDates,
                $this->copyShift,
                $this->newShiftDate,
                $this->currentShiftId
            );

            $this->dispatch('load.shifts');
            $this->dispatch('success', __('Extended successfully'));
        } catch (ValidationException $e) {
            $this->dispatch('error', __($e->getMessage()));
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}