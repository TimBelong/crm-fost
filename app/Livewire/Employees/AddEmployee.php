<?php

declare(strict_types=1);

namespace App\Livewire\Employees;

use App\Models\Files;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Throwable;

class AddEmployee extends EmployeeComponent
{
    public function render(): View|\Illuminate\Foundation\Application|Factory|Application
    {
        $action = 'add';

        return view('pages/employees.livewire.form', [
            'action' => $action,
        ]);
    }

    #[On('employee.residence-permit-file.uploaded')]
    public function addContractFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->residencePermitFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setResidencePermitFile($this->residencePermitFile);
        $this->dispatch('employee-update-residence-permit-file', $fileUuid);
    }

    #[On('employee.id-doc-file.uploaded')]
    public function addEmployeeIdDocFile(string $fileUuid): void
    {
        /** @var Files $file */
        $this->employeeIdDocFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setEmployeeIdDocFile($this->employeeIdDocFile);
        $this->dispatch('employee-update-id-doc-file', $fileUuid);
    }

    #[On('employee.file.attachments.uploaded')]
    public function addUploadedAttachment(string $fileUuid): void
    {
        /** @var Files $file */
        $file = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->addAttachment($file);
    }

    /**
     * @throws ValidationException
     */
    public function save()
    {
        try {
            if ($this->residencePermitFile instanceof Files) {
                $this->form->setResidencePermitFile($this->residencePermitFile);
            }

            if ($this->employeeIdDocFile instanceof Files) {
                $this->form->setEmployeeIdDocFile($this->employeeIdDocFile);
            }

            if ($this->attachments !== null) {
                $this->form->setAttachments($this->attachments);
            }

            $this->form->store();
            $this->dispatch('success', __('Employee created'));
            return redirect()->route('employees.index');
        } catch (ValidationException $e) {
            throw $e;
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }
}
