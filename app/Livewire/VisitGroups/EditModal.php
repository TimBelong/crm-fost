<?php

declare(strict_types=1);

namespace App\Livewire\VisitGroups;
use App\Livewire\VisitGroups\Components\VisitGroupComponent;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class EditModal extends VisitGroupComponent
{
    public function render()
    {
        return view('pages/planning-system.groups.livewire.form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.visit-group')]
    public function mountVisitGroup(?int $visitGroupId = null): void
    {
        $this->form->setShiftVisit($this->shiftVisitRepository->find($visitGroupId));
        $visitGroup = $this->shiftVisitRepository->find($visitGroupId);

        $visit = $this->visitsScheduleRepository->find($visitGroup->getVisitId());
        $this->form->setVisitId($visit->getId());
        $this->form->setVisit($visit);

        $this->form->setSupervisorId($visitGroup->getSupervisorId());
        $this->form->setSupervisor($this->employeesRepository->find($visitGroup->getSupervisorId()));

        $this->form->setVisitAttendance($this->shiftVisitService->mapShiftAttendance($this->form->shift_visit->attendances));
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Visit group updated'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }
}
