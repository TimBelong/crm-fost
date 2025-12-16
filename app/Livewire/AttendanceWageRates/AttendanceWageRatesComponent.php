<?php

namespace App\Livewire\AttendanceWageRates;

use Livewire\Attributes\On;
use Livewire\Component;
use App\Livewire\Forms\AttendanceWageRatesForm;
use App\Repositories\AttendanceWageRatesRepository;
use App\Repositories\VisitTypesRepository;

class AttendanceWageRatesComponent extends Component
{
    public AttendanceWageRatesForm $form;
    public bool $visitTypeExists = false;
    protected AttendanceWageRatesRepository $attendanceWageRatesRepository;
    protected VisitTypesRepository $visitTypesRepository;

    public function __construct()
    {
        $this->attendanceWageRatesRepository = app(AttendanceWageRatesRepository::class);
        $this->visitTypesRepository = app(VisitTypesRepository::class);
    }
    
    #[On('attendance_wage_rates.change.visit_type')]
    public function changeVisitType(?int $visitTypeId = null)
    {
        if ($visitTypeId) {
            /* @var \App\Models\VisitTypes $visitType */
            $visitType = $this->visitTypesRepository->find($visitTypeId);
            
            if ($visitType) {
                $this->form->setVisitTypeId($visitType->getId());
                $this->form->setVisitType($visitType);
                
                $exists = $this->attendanceWageRatesRepository->existsByVisitType($visitType->getId());
                $this->visitTypeExists = $exists;
            }
        }
    }

    #[On('attendance_wage_rates.unselect.visit_type')]
    public function unselectVisitType()
    {
        $this->form->setVisitTypeId(null);
        $this->form->setVisitType(null);
        $this->visitTypeExists = false;
    }

    #[On('attendance_wage_rates.change.type')]
    public function changeType(?string $type = null)
    {
        if ($type) {
            $this->form->setType($type);
        }
    }

    public function render()
    {
        return view('livewire.wage-rates.wage-rate-rule-component');
    }
}
