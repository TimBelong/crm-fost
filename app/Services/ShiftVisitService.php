<?php

declare(strict_types=1);

namespace App\Services;

use App\DataObjects\EmployeesDto;
use App\DataObjects\ShiftAttendanceDto;
use App\Models\ShiftAttendance;
use App\Repositories\EmployeesRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ShiftVisitService
{
    public function __construct(
        private readonly ?EmployeesRepository $employeesRepository = null,
    ) {
    }

    public function mapShiftAttendance(\Illuminate\Database\Eloquent\Collection $items): Collection
    {
        if ($items->isEmpty()) {
            return collect();
        }

        return $items->map(function (ShiftAttendance $item) {
            $employee = $item->employee;

            return new ShiftAttendanceDto(
                id:          $item->getId(),
                shift_id:    $item->getShiftId(),
                employee_id: $item->getEmployeeId(),
                from:        $item->getFrom(),
                to:          $item->getTo(),
                hours:       $item->getHours(),
                total:       $item->getTotal(),
                paid:        !empty($item->getPaid()) ? Carbon::parse($item->getPaid()) : null,
                absence:     (bool)($item->getAbsence() ?? false),
                note:        $item->getNote(),
                employee:    new EmployeesDto(
                                 id:          $employee->getId(),
                                 first_name:  $employee->getFirstName(),
                                 last_name:   $employee->getLastName(),
                                 id_document: $employee->getIdDocument(),
                             ),
            );
        });
    }

    public function getEmployeeDtoFromRepository(?int $employeeId): ?EmployeesDto
    {
        if (!$employeeId) {
            return null;
        }

        $employee = $this->employeesRepository->find($employeeId);

        return $employee ? new EmployeesDto(
            id:          $employee->getId(),
            first_name:  $employee->getFirstName(),
            last_name:   $employee->getLastName(),
            id_document: $employee->getIdDocument(),
        ) : null;
    }
}
