<?php

declare(strict_types=1);

namespace App\Livewire\AttendanceWageRates;

use App\Exceptions\Services\ServiceException;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use App\Livewire\AttendanceWageRates\AttendanceWageRatesComponent;
use Throwable;

class AddAttendanceWageRatesModal extends AttendanceWageRatesComponent
{

    public function render()
    {
        return view('pages/attendance-wage-rates/livewire/form', [
            'action' => 'add',
        ]);
    }

    #[On('modal.add.attendance_wage_rates')]
    public function mountAdd()
    {
        $this->form->reset();
        $this->visitTypeExists = false;
    }

    public function save(): void
    {
        try {
            $this->form->store();
            $this->visitTypeExists = false;
            $this->dispatch('success', __('Default wage rate created'));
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

