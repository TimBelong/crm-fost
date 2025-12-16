<?php

namespace App\Observers;

use App\Models\VisitsSchedule;
use App\Services\VisitsService;


class VisitsScheduleObserver
{
    protected VisitsService $visitsService;

    public function __construct(VisitsService $visitsService)
    {
        $this->visitsService = $visitsService;
    }

    /**
     * Handle the VisitsSchedule "updated" event.
     */
    public function updated(VisitsSchedule $visitsSchedule): void
    {
       $this->visitsService->handleScheduleUpdate($visitsSchedule);
    }
}
