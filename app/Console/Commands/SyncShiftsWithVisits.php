<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\VisitsSchedule;
use App\Services\VisitsService;
use Illuminate\Console\Command;

class SyncShiftsWithVisits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'visits:sync-shifts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync shifts for all visits with employee_id';

    /**
     * Execute the console command.
     */
    public function handle(VisitsService $visitsService): int
    {
        $this->info('Starting to sync shifts with visits...');

        $visits = VisitsSchedule::whereNotNull('employee_id')->get();

        foreach ($visits as $visit) {
            $visitsService->syncShiftWithVisit($visit->getId());
        }

        $this->info('Done! Synced shifts for visits.');
        return 0;
    }
}