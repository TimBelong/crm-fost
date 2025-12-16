<?php

declare(strict_types=1);

namespace App\Livewire\EmployeeWageRates;

use App\Exceptions\Services\ServiceException;
use App\Repositories\AttendanceWageRatesRepository;
use App\Repositories\EmployeesRepository;
use App\Services\EmployeeWageRatesService;
use Illuminate\Support\Collection;
use Livewire\Component;
use Livewire\Attributes\On;
use Exception;

class EmployeeWageRatesMatrix extends Component
{
    public Collection $employees;
    public Collection $visitTypes;
    public string $searchTerm = '';
    public int $refreshCount = 0;

    protected EmployeesRepository $employeesRepository;
    protected AttendanceWageRatesRepository $attendanceWageRatesRepository;
    protected EmployeeWageRatesService $employeeWageRatesService;

    public function __construct()
    {
        $this->employeesRepository = app(EmployeesRepository::class);
        $this->attendanceWageRatesRepository = app(AttendanceWageRatesRepository::class);
        $this->employeeWageRatesService = app(EmployeeWageRatesService::class);
    }

    public function mount(): void
    {
        $this->loadData();
    }

    public function loadData(): void
    {
        $this->employees = $this->employeesRepository->getAllEmployees($this->searchTerm);
        $this->visitTypes = $this->attendanceWageRatesRepository->getActiveWithVisitTypes();
    }


    public function updateWageRate(int $employeeId, int $visitTypeId, ?float $amount): void
    {
        try {
            $this->employeeWageRatesService->updateEmployeeWageRate($employeeId, $visitTypeId, $amount);
            $this->skipRender();
        } catch (ServiceException $e) {
            $this->dispatch('error', $e->getMessage());
        } catch (Exception $e) {
            $this->dispatch('error', __('Failed to update wage rate'));
        }
    }

    public function updatedSearchTerm(): void
    {
        $this->loadData();
    }

    #[On('refreshMatrix')]
    public function refreshMatrix(): void
    {
        $this->loadData();
        $this->refreshCount++;
    }

    public function getEmployeeRates(int $employeeId): array
    {
        $visitTypeIds = $this->visitTypes->map(fn($visitType) => $visitType->getVisitTypeId())->toArray();
        return $this->employeeWageRatesService->getEmployeeRatesForVisitTypes($employeeId, $visitTypeIds);
    }

    public function render()
    {
        return view('livewire.employee-wage-rates.employee-wage-rates-matrix');
    }
}

