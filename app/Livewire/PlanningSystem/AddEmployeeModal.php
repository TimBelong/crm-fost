<?php

namespace App\Livewire\PlanningSystem;

use App\Livewire\Employees\EmployeeComponent;
use App\Livewire\Forms\EmployeeForm;
use App\Models\Files;
use App\Models\Companies;
use App\Repositories\ClientBranchesRepository;
use Livewire\Attributes\On;
use Illuminate\Validation\ValidationException;
use Throwable;

class AddEmployeeModal extends EmployeeComponent
{
    public EmployeeForm $form;
    public ?Companies $company = null;
    protected ?ClientBranchesRepository $branchRepository = null;

    public function __construct()
    {
        $this->branchRepository = app(ClientBranchesRepository::class);
    }

    public function render()
    {
        return view('pages/planning-system.livewire.add-employee-modal', [
            'action' => 'add',
        ]);
    }

    #[On('planning.id-doc-file.uploaded')]
    public function addEmployeeIdDocFileFromPlanning(string $fileUuid): void
    {
        /** @var Files $file */
        $this->employeeIdDocFile = Files::query()->where('uuid', '=', $fileUuid)->first();
        $this->form->setEmployeeIdDocFile($this->employeeIdDocFile);
    }

    public function save(): void
    {
        try {
            if ($this->employeeIdDocFile instanceof Files) {
                $this->form->setEmployeeIdDocFile($this->employeeIdDocFile);
            }

            $this->form->store();
            $this->dispatch('load.shifts');
            $this->dispatch('success', __('Employee created'));
            $this->employeeIdDocFile = null;
        } catch (ValidationException $e) {
            $this->dispatch('error', __($e->getMessage()));
        } catch (Throwable $e) {
            $this->dispatch('error', __($e->getMessage()));
        }
    }

    public function hydrate(): void
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }
}
