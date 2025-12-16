<?php

declare(strict_types=1);

namespace App\Livewire\Employees;

use App\Models\Companies;
use App\Models\Departments;
use App\Models\Employees;
use App\Models\Files;
use App\Models\Suppliers;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class UpdateEmployee extends EmployeeComponent
{
    public function render()
    {
        return view('pages/employees.livewire.form', [
            'action' => 'update',
        ]);
    }

    public function mount(): void
    {
        if ($this->employee->residencePermit()->first() instanceof Files === false) {
            $this->residencePermitFile = new Files();
        } else {
            $this->residencePermitFile = $this->employee->residencePermit;
        }

        if ($this->employee->employeeIdDoc()->first() instanceof Files === false) {
            $this->employeeIdDocFile = new Files();
        } else {
            $this->employeeIdDocFile = $this->employee->employeeIdDoc;
        }

        if ($this->employee->attachments()->count() > 0) {
            $this->attachments = $this->employee->attachments()->orderBy('created_at', 'desc')->get();
        }

        $this->form->setEmployee($this->employee);
        $this->form->setCompaniesId(
            $this->employee?->companies?->map(function (Companies $company) {
                return [
                    'id' => $company->getId(),
                    'text' => $company->getName(),
                ];
            })->toArray()
        );
        $this->form->setDepartmentsId(
            $this->employee?->departments?->map(function (Departments $department) {
                return [
                    'id' => $department->getId(),
                    'text' => $department->getName(),
                ];
            })->toArray()
        );
        $this->form->setSuppliersId(
            $this->employee?->suppliers?->map(function (Suppliers $supplier) {
                return [
                    'id' => $supplier->getId(),
                    'text' => $supplier->getCompanyName(),
                ];
            })->toArray()
        );
        $this->form->setRoles(
            $this->employee?->roles?->pluck('role')->toArray()
        );

        $this->form->setOvertimeRate($this->employee->getOvertimeRate());
        $this->form->setDayShiftRate($this->employee->getDayShiftRate());
        $this->form->setNightShiftRate($this->employee->getNightShiftRate());

        // Set driver fields
        $this->form->setIsDriver($this->employee->getIsDriver());
        $this->form->setDriverLicenseExpiryDate($this->employee->getDriverLicenseExpiryDate()?->format('Y-m-d'));
        $this->form->setLicenseDriverNumber($this->employee->getLicenseDriverNumber());

        if ($this->employee->getContractValidFrom() && $this->employee->getContractValidUntil()) {
            $this->is_fixed_term_contract = true;
            $this->form->setIsFixedTermContract((int) $this->is_fixed_term_contract);
        }
    }

    #[On('employee.residence-permit-file.uploaded')]
    public function addResidencePermitFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->residencePermitFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setResidencePermitFile($this->residencePermitFile);
        $this->dispatch('employees-update-residence-permit-file', $this->residencePermitFile);
    }

    #[On('employee.id-doc-file.uploaded')]
    public function addEmployeeIdDocFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->employeeIdDocFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setEmployeeIdDocFile($this->employeeIdDocFile);
        $this->dispatch('employees-update-id-doc-file', $this->employeeIdDocFile);
    }

    #[On('employee.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $file->setRelationId($this->employee->getId());
        $file->setRelationType(Employees::class);
        $file->save();
        $this->addAttachment($file);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            $this->form->setResidencePermitFile($this->residencePermitFile);
            $this->form->setEmployeeIdDocFile($this->employeeIdDocFile);
            $this->form->update();
            $this->dispatch('success', __('Employee updated'));
            return redirect()->route('employees.update', ['employee' => $this->employee->getId()]);
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
            return null;
        }
    }
}
