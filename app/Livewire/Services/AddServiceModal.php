<?php

namespace App\Livewire\Services;

use App\Livewire\Forms\ServiceForm;
use App\Models\Companies;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Throwable;

class AddServiceModal extends Component
{
    public ServiceForm $form;
    public ?Companies $company;

    public function mount(Companies $company): void
    {
        $this->company = $company;
        $this->form->setCompanyId($company->getId());
    }

    public function render()
    {
        return view('livewire.service.form', [
            'action' => 'add',
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Service created'));
        } catch (ValidationException $e) {
            throw $e;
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
