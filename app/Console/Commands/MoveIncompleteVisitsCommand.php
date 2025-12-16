<?php

namespace App\Console\Commands;

use App\Enums\EmployeeRoles;
use App\Models\Employees;
use App\Models\Shift;
use App\Repositories\EmployeesRepository;
use App\Repositories\ShiftRepository;
use App\Services\PlanningSystemService;
use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MoveIncompleteVisitsCommand extends Command
{
    protected $signature = 'app:move-incomplete-visits';
    protected $description = 'Move incomplete regular visits for retail non HMG employees to the next day';

    public function handle(): int
    {
        $this->info('Starting to move incomplete regular visits for retail non HMG employees...');

        /** @var EmployeesRepository $employeeRepository */
        $employeeRepository = (app(EmployeesRepository::class));
        $shitfRepository = app(ShiftRepository::class);
        $planningSystemService = app(PlanningSystemService::class);

        $employees = $employeeRepository->findByRole(EmployeeRoles::RETAIL_NON_HMG);

        $this->info('Found ' . $employees->count() . ' employees with role RETAIL_NON_HMG');

        if (empty($employees)) {
            $this->warn('No employees found. Exiting.');

            return 0;
        }

        DB::beginTransaction();

        try {
            /** @var Employees $employee */
            foreach ($employees as $employee) {
                $this->line('Employee ID: ' . $employee->getId());
                if ($employee->todayShift instanceof Shift) {
                    $activeVisits = $shitfRepository->findActiveNonScheduleVisits($employee->todayShift->getId());
                    $employee->todayShift->visits()->detach($activeVisits);
                    $newShift = $planningSystemService->copyShiftToDate(
                        $employee->todayShift->getId(),
                        Carbon::parse($employee->todayShift->getDate())->addDay()->toDateString()
                    );

                    $newShift->visits()->attach($activeVisits);
                }
            }

            DB::commit();

            $this->newLine();
            $this->info('Command completed successfully!');

            return 0;
        } catch (Exception $e) {
            DB::rollBack();
            $this->error('Error during processing: ' . $e->getMessage());
            $this->error('File: ' . $e->getFile() . ':' . $e->getLine());

            return 1;
        }
    }
}