<?php

namespace App\Livewire\Services;

use App\Livewire\Forms\ServiceForm;
use App\Models\Companies;
use App\Models\Services;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class UpdateServiceModal extends Component
{
    public ServiceForm $form;
    public ?int $company_id = null;
    public ?Companies $company;

    public function mount(Companies $company): void
    {
        $this->company = $company;
        $this->form->setCompanyId($company->getId());
    }

    #[On('modal.update.service')]
    public function mountService(int $serviceId)
    {
        $this->form->setService(Services::findOrFail($serviceId));
    }

    public function render()
    {
        return view('livewire.service.form', [
            'action' => 'update',
        ]);
    }

    public function save()
    {
        try {
            $this->form->update();
            $this->dispatch('success', __('Service updated'));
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
