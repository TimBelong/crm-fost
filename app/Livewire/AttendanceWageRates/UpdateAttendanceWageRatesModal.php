<?php

declare(strict_types=1);

namespace App\Livewire\AttendanceWageRates;

use App\Exceptions\Services\ServiceException;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use App\Livewire\AttendanceWageRates\AttendanceWageRatesComponent;
use Throwable;

class UpdateAttendanceWageRatesModal extends AttendanceWageRatesComponent
{
    public function render()
    {
        return view('pages/attendance-wage-rates/livewire/form', [
            'action' => 'update',
        ]);
    }

    #[On('modal.update.attendance-wage-rates')]
    public function mountUpdate(int $attendanceWageRateId)
    {
        $attendanceWageRate = $this->attendanceWageRatesRepository->find($attendanceWageRateId);
        /**@var \App\Models\VisitTypes $visitType */
        $visitType = $this->visitTypesRepository->find($attendanceWageRate->visitType->getId());
        $this->form->setAttendanceWageRateId($attendanceWageRate->getId());
        $this->form->setVisitTypeId($visitType->getId());
        $this->form->setVisitType($visitType);
        $this->form->setAmount($attendanceWageRate->getAmount());
        $this->form->setType($attendanceWageRate->getType());
        $this->form->setIsActive($attendanceWageRate->getIsActive());
        $this->visitTypeExists = true;
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->visitTypeExists = false;
            $this->dispatch('success', __('Default wage rate updated'));
        } catch (ValidationException $e) {
            throw $e;
        } catch (ServiceException $e) {
            $this->dispatch('error', $e->getMessage());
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

