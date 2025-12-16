<?php

namespace App\Console\Commands;

use App\Models\Employees;
use App\Traits\RbacAssigmentTrait;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;

class AssignShiftPermission extends Command
{
    use RbacAssigmentTrait;
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:assign-shift-permission';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assigns visits.shift-management permission to all users associated with employees';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting to assign shift-management permission to employee users...');

        // Get all employees
        $employees = Employees::all();
        $this->info('Found ' . $employees->count() . ' employees');

        // Process each employee
        foreach ($employees as $employee) {
            // Get the related user
            $user = $employee->user;

            // Skip if user doesn't exist
            if (!$user) {
                $this->warn('Employee ID: ' . $employee->getId() . ' has no associated user. Skipping.');
                continue;
            }

            $this->assignPermission($user, 'visits.shift-management');

            $this->info('Permission assigned to User ID: ' . $user->getId());
        }

        $this->newLine();
        $this->info('Command completed successfully!');

        return 0;
    }
}