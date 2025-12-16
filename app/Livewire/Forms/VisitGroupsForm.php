<?php

namespace App\Livewire\Forms;

use App\Models\ClientBranches;
use App\Models\Clients;
use App\Models\Employees;
use App\Models\ShiftVisit;
use App\Models\VisitGroups;
use App\Models\VisitsSchedule;
use App\Repositories\VisitGroupsRepository;
use App\Services\VisitGroupService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Validate;
use Livewire\Form;

class VisitGroupsForm extends Form
{
    public ?ShiftVisit $shift_visit = null;
    public ?Employees $supervisor = null;
    public ?VisitsSchedule $visit = null;
    #[Validate('required|int')]
    public ?int $visit_id = null;
    #[Validate('required|int')]
    public ?int $supervisor_id = null;
    public array|Collection|null $visit_attendance = null;

    public function setShiftVisit(ShiftVisit $visitGroup)
    {
        $this->shift_visit = $visitGroup;

        $this->visit_id = $visitGroup->getVisitId();
        $this->supervisor_id = $visitGroup->getSupervisorId();
    }

    /**
     * @return array|Collection|null
     */
    public function getVisitAttendance(): array|Collection|null
    {
        return $this->visit_attendance;
    }

    /**
     * @param array|Collection|null $visit_attendance
     *
     * @return VisitGroupsForm
     */
    public function setVisitAttendance(array|Collection|null $visit_attendance): VisitGroupsForm
    {
        $this->visit_attendance = collect($visit_attendance);
        return $this;
    }


    /**
     * @return int|null
     */
    public function getVisitID(): ?int
    {
        return $this->visit_id;
    }

    /**
     * @param int|null $visit_id
     *
     * @return VisitGroupsForm
     */
    public function setVisitId(?int $visit_id): VisitGroupsForm
    {
        $this->visit_id = $visit_id;

        return $this;
    }

    public function getVisit(): ?VisitsSchedule
    {
        return $this->visit;
    }

    public function setVisit(?VisitsSchedule $visit): VisitGroupsForm
    {
        $this->visit = $visit;

        return $this;
    }

    /**
     * @return int|null
     */
    public function getSupervisorId(): ?int
    {
        return $this->supervisor_id;
    }

    /**
     * @param int|null $supervisor_id
     *
     * @return VisitGroupsForm
     */
    public function setSupervisorId(?int $supervisor_id): VisitGroupsForm
    {
        $this->supervisor_id = $supervisor_id;

        return $this;
    }

    public function getSupervisor(): ?Employees
    {
        return $this->supervisor;
    }

    public function setSupervisor(?Employees $supervisor): VisitGroupsForm
    {
        $this->supervisor = $supervisor;

        return $this;
    }

    public function supervisorLabel(): ?string
    {
        return $this->supervisor?->label();
    }

    public function store(): true
    {
        $this->validate();

        DB::transaction(function () {
            $params = [
                'visit_id' => $this->getVisitID(),
                'supervisor_id' => $this->getSupervisorId(),
            ];

            $visitGroupService = app(VisitGroupService::class);
            $visitGroupService->createVisitGroup(
                $params,
                $this->getVisitAttendance(),
            );
        });

        $this->reset();

        return true;
    }

    public function update(): void
    {
        $this->validate();

        DB::transaction(function () {
            $params = [
                'visit_id' => $this->getVisitID(),
                'supervisor_id' => $this->getSupervisorId(),
            ];

            $visitGroupService = app(VisitGroupService::class);
            $visitGroupService->updateVisitGroup(
                $this->visit_group->getId(),
                $params,
                $this->getVisitAttendance()
            );
        });

        $this->reset();
    }
}
