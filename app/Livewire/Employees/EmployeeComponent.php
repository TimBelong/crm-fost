<?php

declare(strict_types=1);

namespace App\Livewire\Employees;

use App\Enums\EmployeeRoles;
use App\Livewire\Forms\EmployeeForm;
use App\Models\Companies;
use App\Models\Employees;
use App\Models\Files;
use App\Repositories\EmployeesRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

class EmployeeComponent extends Component
{
    public EmployeeForm $form;
    public ?Employees $employee = null;
    public ?Companies $company = null;
    protected ?EmployeesRepository $employeesRepository = null;
    public bool $is_fixed_term_contract = false;
    public ?Files $residencePermitFile = null;
    public ?Files $employeeIdDocFile = null;
    public Collection|null $attachments = null;
    public bool $isSupplier = false;

    #[On('employees.change.departments')]
    public function changeDepartments(?int $departmentId = null, ?string $departmentName = null): void
    {
        $formDepartments = $this->form->getDepartmentsId() ?? [];
        $this->form->setDepartmentsId(selectItems($departmentId, $departmentName, $formDepartments));
        $this->skipRender();
    }

    #[On('employees.unselect.departments')]
    public function unselectDepartments(?int $departmentId = null): void
    {
        $formDepartments = $this->form->getDepartmentsId() ?? [];
        $this->form->setDepartmentsId(unselectItems($departmentId, $formDepartments));
        $this->skipRender();
    }

    #[On('employees.change.role')]
    public function changeRole(?string $role = null): void
    {
        $currentRoles = $this->form->getRoles() ?? [];
        if (!in_array($role, $currentRoles, true)) {
            $currentRoles[] = $role;
            $this->form->setRoles($currentRoles);
        }
        if($role === EmployeeRoles::SUBSUPPLIER) {
            $this->isSupplier = true;
        }
    }

    #[On('employees.unselect.role')]
    public function unselectRole(?string $role = null): void
    {
        $currentRoles = $this->form->getRoles() ?? [];
        $updatedRoles = array_filter($currentRoles, fn($item) => $item !== $role);
        $this->form->setRoles(array_values($updatedRoles));
        if($role === EmployeeRoles::SUBSUPPLIER) {
            $this->isSupplier = false;
        }
    }

    #[On('employees.change.companies')]
    public function changeCompanies(?int $companyId = null, ?string $companyName = null): void
    {
        $formCompanies = $this->form->getCompaniesId() ?? [];
        $this->form->setCompaniesId(selectItems($companyId, $companyName, $formCompanies));
        $this->skipRender();
    }

    #[On('employees.unselect.companies')]
    public function unselectCompanies(?int $companyId = null): void
    {
        $formCompanies = $this->form->getCompaniesId() ?? [];
        $this->form->setCompaniesId(unselectItems($companyId, $formCompanies));
        $this->skipRender();
    }

    #[On('employees.change.suppliers')]
    public function changeSuppliers(?int $supplierId = null, ?string $supplierName = null): void
    {
        $formSuppliers = $this->form->getSuppliersId() ?? [];
        $this->form->setSuppliersId(selectItems($supplierId, $supplierName, $formSuppliers));
        $this->skipRender();
    }

    #[On('employees.unselect.suppliers')]
    public function unselectSuppliers(?int $supplierId = null): void
    {
        $formSuppliers = $this->form->getSuppliersId() ?? [];
        $this->form->setSuppliersId(unselectItems($supplierId, $formSuppliers));
        $this->skipRender();
    }

    #[On('employee.change.doc_valid_date')]
    public function changeDocValidlDate(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setDocValidDate(Carbon::parse($date)->format('Y-m-d'));
            $this->skipRender();
        }
    }

    #[On('employee.change.res_valid_date')]
    public function changeResValidlDate(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setResValidDate(Carbon::parse($date)->format('Y-m-d'));
        }
        $this->skipRender();
    }

    #[On('employee.change.contract_valid_from')]
    public function changeContractValidFrom(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setContractValidFrom(Carbon::parse($date)->format('Y-m-d'));
        }
        $this->skipRender();
    }

    #[On('employee.change.contract_valid_until')]
    public function changeContractValidUntil(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setContractValidUntil(Carbon::parse($date)->format('Y-m-d'));
        }
        $this->skipRender();
    }

    #[On('employee.change.residence_permit')]
    public function changeResidencePermit(?int $value = null): void
    {
        if ($value !== null) {
            $this->form->setResidencePermit($value);
        }
        $this->skipRender();
    }

    #[On('employees.change.day_shift_rate')]
    public function changeDayShiftRate(?int $wageRateId = null): void
    {
        $this->form->setDayShiftRate($wageRateId);
        $this->skipRender();
    }

    #[On('employees.change.night_shift_rate')]
    public function changeNightShiftRate(?int $wageRateId = null): void
    {
        $this->form->setNightShiftRate($wageRateId);
        $this->skipRender();
    }

    #[On('employees.change.overtime_rate')]
    public function changeOvertimeRate(?int $wageRateId = null): void
    {
        $this->form->setOvertimeRate($wageRateId);
        $this->skipRender();
    }

    public function toggleFixedTermContract($value): void
    {
        $this->is_fixed_term_contract = (bool)$value;
        $this->form->setIsFixedTermContract($value ? 1 : 0);
        if ($this->is_fixed_term_contract === false) {
            $this->form->setContractValidUntil(null);
        }
    }

    public function toggleIsDriver($value): void
    {
        $this->form->setIsDriver((bool)$value);
        if (!$value) {
            $this->form->setDriverLicenseExpiryDate(null);
            $this->form->setLicenseDriverNumber(null);
        }
    }

    #[On('employee.change.driver_license_expiry_date')]
    public function changeDriverLicenseExpiryDate(?string $date = null): void
    {
        if ($date !== null) {
            $this->form->setDriverLicenseExpiryDate(Carbon::parse($date)->format('Y-m-d'));
        }
        $this->skipRender();
    }

    public function addAttachment(Files $file): void
    {
        if ($this->attachments === null) {
            $this->attachments = collect();
        }

        $this->attachments->prepend($file);
        $this->dispatch('file.attachments.uploaded', $file->getUuid());
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}