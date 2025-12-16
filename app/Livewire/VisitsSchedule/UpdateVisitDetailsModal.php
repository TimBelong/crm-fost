<?php

namespace App\Livewire\VisitsSchedule;

use App\Models\Companies;
use App\Models\VisitsSchedule;
use App\Repositories\VisitsScheduleRepository;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Throwable;

class UpdateVisitDetailsModal extends UpdateVisitModal
{
    protected VisitsScheduleRepository $visitsScheduleRepository;
    public ?VisitsSchedule $originalVisit = null;

    public function __construct()
    {
        parent::__construct();
        $this->visitsScheduleRepository = app(VisitsScheduleRepository::class);
    }

    public function render()
    {
        return view('pages/visits-schedule.livewire.details-form', [
            'action' => 'update',
        ]);
    }

    #[On('visit.change.car_id')]
    public function changeCarId(?int $carId = null)
    {
        $this->form->setCarId($carId);
        $this->form->setCar($this->carsRepository->find($carId));
    }

    #[On('visit.change.employee_id')]
    public function changeEmployeeId(?int $employeeId = null)
    {
        $this->form->setEmployeeId($employeeId);
        $this->form->setEmployee($this->employeesRepository->find($employeeId));
    }

    #[On('visit.change.visit_date')]
    public function changeVisitDate(string $date)
    {
        $date = date('Y-m-d', strtotime($date));
        $this->form->setDate($date);
    }

    #[On('visit.change.work_start_datetime')]
    public function changeWorkStartDatetime(string $datetime)
    {
        if (!empty($datetime)){
            $datetime = Carbon::parse($datetime, config('app.timezone_display'))->utc()->format('Y-m-d H:i:s');
            $this->form->setWorkStartDatetime($datetime);
        }
    }

    #[On('visit.change.work_end_datetime')]
    public function changeWorkEndDatetime(string $datetime)
    {
        if (!empty($datetime)){
            $datetime = Carbon::parse($datetime, config('app.timezone_display'))->utc()->format('Y-m-d H:i:s');
            $this->form->setWorkEndDatetime($datetime);
        }
    }


    public function save()
    {
        try {
            $visitId = $this->form->getVisit()->getId();
            $this->form->update();
            $visit = $this->visitsScheduleRepository->find($visitId);

            $originalVisit = $visit->getParentId() ?
                $this->visitsScheduleRepository->find($visit->getParentId())
                : $visit;

            $view = view('pages.visits-schedule._partials._visit-details', [
                'visit' => $visit,
                'originalVisit' => $originalVisit,
            ])->render();

            $this->dispatch('success', __('Visit updated'), ['view' => $view]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', $e->getMessage());
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
        $this->form->resetErrorBag();
        $this->form->resetValidation();
    }
}
