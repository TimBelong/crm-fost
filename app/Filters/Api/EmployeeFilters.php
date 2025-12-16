<?php

declare(strict_types=1);

namespace App\Filters\Api;

use App\Filters\QueryFilters;
use Illuminate\Http\Request;

class EmployeeFilters extends QueryFilters
{
    public function __construct(Request $request)
    {
        parent::__construct($request);
    }

    public function firstName(?string $firstName = null)
    {
        if (empty($firstName)) {
            return $this->builder;
        }

        return $this->builder->where('first_name', 'like', '%' . $firstName . '%');
    }

    public function lastName(?string $lastName = null)
    {
        if (empty($lastName)) {
            return $this->builder;
        }

        return $this->builder->where('last_name', 'like', '%' . $lastName . '%');
    }

    public function idDoc(?string $idDoc = null)
    {
        if (empty($idDoc)) {
            return $this->builder;
        }

        return $this->builder->where('id_document', 'like', '%' . $idDoc . '%');
    }
}