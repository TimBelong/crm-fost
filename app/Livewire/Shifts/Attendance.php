<?php

declare(strict_types=1);

namespace App\Livewire\Shifts;

use App\Livewire\Shifts\Component\AttendanceComponent;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Throwable;

class Attendance extends AttendanceComponent
{
    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        return view('pages/planning-system.attendance.livewire.form', [
            'action' => 'edit',
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            $shiftId = $this->form->shift->getId();
            $this->form->syncRecords();
            $this->dispatch('success', __('Visit attendance updated'));

            return redirect()->route('attendance.manage', $shiftId);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }

        return null;
    }
}
