<?php

declare(strict_types=1);

namespace App\Services;

use App\DataObjects\AttendanceWageRatesDto;
use App\Exceptions\Services\ServiceException;
use App\Models\AttendanceWageRates;
use App\Models\EmployeeWageRates;
use App\Repositories\AttendanceWageRatesRepository;
use App\Repositories\EmployeeWageRatesRepository;
use App\Repositories\VisitTypesRepository;
use App\Repositories\EmployeesRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;
use App\Models\VisitTypes;

class AttendanceWageRatesService
{
    public function __construct(
        private readonly AttendanceWageRatesRepository $attendanceWageRatesRepository,
        private readonly EmployeeWageRatesRepository $employeeWageRatesRepository,
        private readonly EmployeesRepository $employeesRepository,
        private readonly VisitTypesRepository $visitTypesRepository
    ) {
    }

    public function createWageRate(
        int $visitTypeId,
        float $amount,
        string $type,
        int $isActive,
        bool $updateEmployeeRates = false
    ): AttendanceWageRates {
        return DB::transaction(function () use ($visitTypeId, $amount, $type, $isActive, $updateEmployeeRates) {
            $isNewVisitType = !$this->attendanceWageRatesRepository->existsByVisitType($visitTypeId);

            if ($isNewVisitType) {
                $attendanceWageRate = $this->attendanceWageRatesRepository->create([
                    'visit_type_id' => $visitTypeId,
                    'amount' => $amount,
                    'type' => $type,
                    'is_active' => $isActive,
                ]);

                $this->createEmployeeWageRatesForAllEmployees($visitTypeId, $amount);

                return $attendanceWageRate;
            } else {
                if ($isActive === 1) {
                    $this->attendanceWageRatesRepository->deactivateActiveRatesByVisitType($visitTypeId);
                }

                $attendanceWageRate = $this->attendanceWageRatesRepository->create([
                    'visit_type_id' => $visitTypeId,
                    'amount' => $amount,
                    'type' => $type,
                    'is_active' => $isActive,
                ]);

                if ($updateEmployeeRates) {
                    $this->employeeWageRatesRepository->updateAmountForVisitType(
                        $visitTypeId,
                        $amount
                    );
                }

                return $attendanceWageRate;
            }
        });
    }

    private function createEmployeeWageRatesForAllEmployees(int $visitTypeId, float $amount): void
    {
        $employees = $this->employeesRepository->getAllEmployees();

        if ($employees->isEmpty()) {
            return;
        }

        $records = [];

        foreach ($employees as $employee) {
            $records[] = [
                'visit_type_id' => $visitTypeId,
                'employee_id' => $employee->getId(),
                'amount' => $amount,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $this->employeeWageRatesRepository->bulkCreate($records);
    }

    public function updateWageRate(
        int $wageRateId,
        int $visitTypeId,
        float $amount,
        string $type,
        int $isActive,
        bool $updateEmployeeRates = false
    ): void {
        DB::transaction(function () use ($wageRateId, $visitTypeId, $amount, $type, $isActive, $updateEmployeeRates) {
            if ($isActive === 1) {
                $existingActiveRate = $this->attendanceWageRatesRepository->findActiveRateByVisitType(
                    $visitTypeId,
                    $wageRateId
                );

                if ($existingActiveRate) {
                    throw new ServiceException(
                        __('An active wage rate already exists for this visit type. Please deactivate it first.'),
                        ['visit_type_id' => $visitTypeId, 'existing_rate_id' => $existingActiveRate->getId()],
                        false
                    );
                }
            }

            $this->attendanceWageRatesRepository->update($wageRateId, [
                'visit_type_id' => $visitTypeId,
                'amount' => $amount,
                'type' => $type,
                'is_active' => $isActive,
            ]);

            if ($updateEmployeeRates) {
                $this->employeeWageRatesRepository->updateAmountForVisitType(
                    $visitTypeId,
                    $amount
                );
            }
        });
    }


    public function createDtoFromModel(EmployeeWageRates $employeeWageRate): AttendanceWageRatesDto
    {
        return new AttendanceWageRatesDto(
            employee_id: $employeeWageRate->getEmployeeId(),
            visit_type_id: $employeeWageRate->getVisitTypeId(),
            amount: $employeeWageRate->getAmount()
        );
    }

    public function mapEmployeeRatesToDto(): Collection
    {
        $employeeWageRates = $this->employeeWageRatesRepository->all();
        
        return $employeeWageRates->map(function ($rate) {
            return $this->createDtoFromModel($rate);
        });
    }
}
