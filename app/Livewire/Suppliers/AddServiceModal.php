<?php

namespace App\Livewire\Suppliers;

use App\Livewire\Forms\SupplierForm;
use App\Livewire\Forms\SupplierServicesForm;
use App\Models\Clients;
use App\Models\Suppliers;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;
use Throwable;

class AddServiceModal extends Component
{
    public SupplierServicesForm $form;

    public function mount(Suppliers $supplier)
    {
        $this->form->setSupplier($supplier);
        $this->form->setSupplierId($supplier->getId());
    }

    public function render()
    {
        $action = 'add';
        return view('livewire.supplier.add-service-form', [
            'action' => $action,
        ]);
    }

    #[On('modal.change.service')]
    public function changeService(string $serviceId, ?string $serviceName = null)
    {
        $this->form->setServiceId($serviceId);
        $this->form->setServiceName($serviceName);
    }

    /**
     * @throws ValidationException
     */
    public function save(): void
    {
        try {
            $this->form->store();
            $this->dispatch('success', __('Service added'));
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
