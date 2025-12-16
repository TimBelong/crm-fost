<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\Services\ServiceException;
use App\Repositories\EmployeeWageRatesRepository;
use Illuminate\Support\Facades\DB;
use Throwable;

class EmployeeWageRatesService
{
    public function __construct(
        private readonly EmployeeWageRatesRepository $employeeWageRatesRepository
    ) {
    }

    public function getEmployeeWageRate(int $employeeId, int $visitTypeId): ?float
    {
        $rate = $this->employeeWageRatesRepository->findByEmployeeAndVisitType($employeeId, $visitTypeId);
        return $rate?->getAmount();
    }

    public function getEmployeeRatesForVisitTypes(int $employeeId, array $visitTypeIds): array
    {
        $rates = [];

        foreach ($visitTypeIds as $visitTypeId) {
            $rates[$visitTypeId] = $this->getEmployeeWageRate($employeeId, $visitTypeId);
        }

        return $rates;
    }


    public function updateEmployeeWageRate(int $employeeId, int $visitTypeId, ?float $amount): void
    {
        try {
            DB::transaction(function () use ($employeeId, $visitTypeId, $amount) {
                $existingRate = $this->employeeWageRatesRepository->findByEmployeeAndVisitType($employeeId, $visitTypeId);

                if ($existingRate) {
                    if ($amount !== null && $amount > 0) {
                        $this->employeeWageRatesRepository->update($existingRate->getId(), [
                            'amount' => $amount
                        ]);
                    } else {
                        $this->employeeWageRatesRepository->delete($existingRate->getId());
                    }
                } else {
                    // Create new rate only if amount is valid
                    if ($amount !== null && $amount > 0) {
                        $this->employeeWageRatesRepository->create([
                            'employee_id' => $employeeId,
                            'visit_type_id' => $visitTypeId,
                            'amount' => $amount
                        ]);
                    }
                }
            });
        } catch (Throwable $e) {
            DB::rollBack();
            throw new ServiceException($e->getMessage());
        }
        DB::commit();
    }
}

