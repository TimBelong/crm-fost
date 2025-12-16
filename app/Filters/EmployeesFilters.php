<?php

declare(strict_types=1);

namespace App\Filters;

use Carbon\Carbon;
use Illuminate\Http\Request;

class EmployeesFilters extends QueryFilters
{
    public function employeeCompanyId(?int $companyId = null)
    {
        if (empty($companyId)) {
            return $this->builder;
        }

        return $this->builder->whereHas('companies', function ($query) use ($companyId) {
            $query->where('companies.id', $companyId);
        });
    }

    public function employeeFirstName(?string $firstName = null)
    {
        if (empty($firstName)) {
            return $this->builder;
        }

        return $this->builder->where('employees.first_name', 'like', '%' . $firstName . '%');
    }

    public function employeeLastName(?string $lastName = null)
    {
        if (empty($lastName)) {
            return $this->builder;
        }

        return $this->builder->where('employees.last_name', 'like', '%' . $lastName . '%');
    }

    public function employeeEmail(?string $email = null)
    {
        if (empty($email)) {
            return $this->builder;
        }

        return $this->builder->where('employees.email', 'like', '%' . $email . '%');
    }
}