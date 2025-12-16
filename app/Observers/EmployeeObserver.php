<?php

namespace App\Observers;

use App\Models\Employees;

class EmployeeObserver
{
    public function deleted(Employees $employee): void
    {
        $employee->user->delete();
    }
}
