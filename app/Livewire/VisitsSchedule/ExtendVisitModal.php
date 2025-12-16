<?php

namespace App\Livewire\VisitsSchedule;

use App\Models\Materials;
use App\Models\Orders;
use App\Models\VisitsSchedule;
use App\Services\PlanningSystemService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class ExtendVisitModal extends AddVisitModal
{
    public ?VisitsSchedule $visit = null;
    public ?string $parentVisitDate = null;

    public function render()
    {
        return view('pages/visits-schedule.livewire.extend-form', [
            'action' => 'extend',
        ]);
    }

    #[On('modal.extend.visit')]
    public function mountVisit(int $visitId)
    {
        $this->form->setVisit($this->visitsScheduleRepository->find($visitId));
        $this->parentVisitDate = Carbon::parse($this->form->getVisit()->getDate())
            ->tz(config('app.timezone_display'))
            ->format('d.m.Y');
        $this->form->setDate(null);
        $this->visit = $this->form->getVisit();
        $this->form->setOrdersId(
            $this->visit->activeOrdersWithParent()->map(function (Orders $order) {
                return [
                    'id' => $order->getId(),
                    'text' => $order->getOrderNumber(),
                ];
            })->toArray()
        );

        $this->form->setMaterialsId(
            $this->visit->materials->map(function (Materials $material) {
                return [
                    'id' => $material->getId(),
                    'text' => $material->getName(),
                ];
            })->toArray()
        );
    }

    #[On('visit.change.visit_date')]
    public function changeVisitDate(string $date)
    {
        $date = date('Y-m-d', strtotime($date));
        $this->form->setDate($date);
    }

    public function save(): void
    {
        try {
            $visitId = $this->visit->getParentId() ?? $this->visit->getId();
            $this->form->setWorkStartDatetime(null);
            $this->form->setWorkEndDatetime(null);

            /** @var VisitsSchedule $visit */
            $shift = $this->visit->firstShift();

            /** @var PlanningSystemService $planningSystem */
            $planningSystem = app(PlanningSystemService::class);
            $visit = $planningSystem->extendVisit($visitId, $this->form->getDate(), $shift);

            $originalVisit = $visit->getParentId() ?
                $this->visitsScheduleRepository->find($visit->getParentId())
                : $visit;

            $view = view('pages.visits-schedule._partials._visit-details', [
                'visit' => $visit,
                'originalVisit' => $originalVisit,
            ])->render();

            $this->dispatch('success', __('Visit extended'), ['view' => $view]);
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
