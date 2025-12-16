<?php

namespace App\Livewire\Clients;

use App\Livewire\Forms\ClientForm;
use App\Models\Companies;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class AddClientModal extends Component
{
    public ClientForm $form;
    public ?Companies $company = null;

    public function mount(Companies $company)
    {
        $this->company = $company;
        $this->form->setCompanyId($company->getId());
    }

    #[On('modal.add.client')]
    public function mountCompany(int $companyId)
    {
        $this->form->setCompanyId($companyId);
    }

    public function render()
    {
        $action = 'add';
        return view('livewire.client.form', [
            'action' => $action,
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Client created'));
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
